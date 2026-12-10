<?php
/**
 * ARAHLOCAL Frontend Preview — Lightweight Laravel Blade Template Compiler
 *
 * Memungkinkan seluruh file template Laravel Blade (*.blade.php) di resources/views
 * dijalankan langsung untuk preview frontend lokal via PHP built-in server / XAMPP
 * tanpa memerlukan backend Laravel penuh, database MySQL, atau migration.
 */

class ArahlokalBladeEngine
{
    private string $viewsDir;
    private string $cacheDir;
    private array $sections = [];
    private array $sectionStack = [];
    private array $stacks = [];
    private array $pushStack = [];
    private ?string $extendsView = null;

    public function __construct(string $viewsDir, string $cacheDir)
    {
        $this->viewsDir = rtrim($viewsDir, '/\\');
        $this->cacheDir = rtrim($cacheDir, '/\\');
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0777, true);
        }
    }

    public function render(string $view, array $data = []): string
    {
        $this->extendsView = null;
        $output = $this->evaluateView($view, $data);

        while ($this->extendsView !== null) {
            $parent = $this->extendsView;
            $this->extendsView = null;
            $output = $this->evaluateView($parent, $data);
        }

        return $output;
    }

    public function includeView(string $view, array $data = []): string
    {
        $prevExtends = $this->extendsView;
        $this->extendsView = null;
        $html = $this->evaluateView($view, $data);
        $this->extendsView = $prevExtends;
        return $html;
    }

    public function extend(string $layout): void
    {
        $this->extendsView = $layout;
    }

    public function startSection(string $name, ?string $inlineContent = null): void
    {
        if ($inlineContent !== null) {
            $this->sections[$name] = $inlineContent;
            return;
        }
        $this->sectionStack[] = $name;
        ob_start();
    }

    public function endSection(): void
    {
        $name = array_pop($this->sectionStack);
        $content = ob_get_clean();
        if ($name !== null) {
            $this->sections[$name] = $content;
        }
    }

    public function yieldContent(string $name, string $default = ''): string
    {
        return $this->sections[$name] ?? $default;
    }

    public function startPush(string $stack): void
    {
        $this->pushStack[] = $stack;
        ob_start();
    }

    public function endPush(): void
    {
        $stack = array_pop($this->pushStack);
        $content = ob_get_clean();
        if ($stack !== null) {
            $this->stacks[$stack][] = $content;
        }
    }

    public function yieldStack(string $stack): string
    {
        return implode("\n", $this->stacks[$stack] ?? []);
    }

    private function viewPath(string $view): string
    {
        $relative = str_replace('.', DIRECTORY_SEPARATOR, $view) . '.blade.php';
        $fullPath = $this->viewsDir . DIRECTORY_SEPARATOR . $relative;
        if (!file_exists($fullPath)) {
            throw new RuntimeException("Blade view not found: {$view} ({$fullPath})");
        }
        return $fullPath;
    }

    private function evaluateView(string $view, array $data): string
    {
        $sourcePath = $this->viewPath($view);
        $compiledPath = $this->compile($sourcePath);

        $__env = $this;
        extract($data, EXTR_SKIP);

        ob_start();
        include $compiledPath;
        return (string) ob_get_clean();
    }

    private function compile(string $sourcePath): string
    {
        $hash = md5($sourcePath);
        $compiledPath = $this->cacheDir . DIRECTORY_SEPARATOR . $hash . '.php';

        if (!file_exists($compiledPath) || filemtime($compiledPath) < filemtime($sourcePath)) {
            $content = file_get_contents($sourcePath);
            $compiled = $this->compileBladeSyntax($content);
            file_put_contents($compiledPath, $compiled);
        }

        return $compiledPath;
    }

    private function compileBladeSyntax(string $content): string
    {
        // Strip Blade comments {{-- ... --}}
        $content = preg_replace('/\{\{--.*?--\}\}/s', '', $content);

        // Unescaped echo {!! ... !!}
        $content = preg_replace('/\{!!\s*(.+?)\s*!!\}/s', '<?php echo $1; ?>', $content);

        // Escaped echo {{ ... }}
        $content = preg_replace('/\{\{\s*(.+?)\s*\}\}/s', '<?php echo htmlspecialchars((string)($1), ENT_QUOTES, "UTF-8"); ?>', $content);

        // @extends('...')
        $content = preg_replace('/@extends\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php $__env->extend(\'$1\'); ?>', $content);

        // @section('name', 'value') — supports parentheses inside quoted string
        $content = preg_replace('/@section\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*(\'(?:\\\\.|[^\'\\\\])*\'|"(?:\\\\.|[^"\\\\])*")\s*\)/', '<?php $__env->startSection(\'$1\', $2); ?>', $content);

        // @section('name')
        $content = preg_replace('/@section\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php $__env->startSection(\'$1\'); ?>', $content);

        // @endsection
        $content = str_replace('@endsection', '<?php $__env->endSection(); ?>', $content);

        // @yield('name', 'default') and @yield('name')
        $content = preg_replace('/@yield\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*(\'(?:\\\\.|[^\'\\\\])*\'|"(?:\\\\.|[^"\\\\])*")\s*\)/', '<?php echo $__env->yieldContent(\'$1\', $2); ?>', $content);
        $content = preg_replace('/@yield\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php echo $__env->yieldContent(\'$1\'); ?>', $content);

        // @push('stack') and @endpush
        $content = preg_replace('/@push\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php $__env->startPush(\'$1\'); ?>', $content);
        $content = str_replace('@endpush', '<?php $__env->endPush(); ?>', $content);

        // @stack('stack')
        $content = preg_replace('/@stack\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php echo $__env->yieldStack(\'$1\'); ?>', $content);

        // @include('view', [...]) and @include('view')
        $content = preg_replace('/@include\(\s*[\'"]([^\'"]+)[\'"]\s*,\s*(\[.+?\])\s*\)/s', '<?php echo $__env->includeView(\'$1\', array_merge(get_defined_vars(), $2)); ?>', $content);
        $content = preg_replace('/@include\(\s*[\'"]([^\'"]+)[\'"]\s*\)/', '<?php echo $__env->includeView(\'$1\', get_defined_vars()); ?>', $content);

        // Control structures: @if, @elseif, @else, @endif, @foreach, @endforeach, @php, @endphp
        $content = preg_replace('/@elseif\s*\((.+)\)/', '<?php elseif ($1): ?>', $content);
        $content = preg_replace('/@if\s*\((.+)\)/', '<?php if ($1): ?>', $content);
        $content = str_replace('@else', '<?php else: ?>', $content);
        $content = str_replace('@endif', '<?php endif; ?>', $content);
        $content = preg_replace('/@foreach\s*\((.+)\)/', '<?php foreach ($1): ?>', $content);
        $content = str_replace('@endforeach', '<?php endforeach; ?>', $content);
        $content = str_replace('@php', '<?php', $content);
        $content = str_replace('@endphp', '?>', $content);

        return $content;
    }
}

if (!function_exists('asset')) {
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        if ($path === '' || $path === '/') {
            return '/';
        }
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('request_is')) {
    function request_is(string $pattern): bool
    {
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $uri = trim($uri, '/');
        $pattern = trim($pattern, '/');
        if ($pattern === '') {
            return $uri === '';
        }
        if (str_ends_with($pattern, '*')) {
            return str_starts_with($uri, rtrim($pattern, '*'));
        }
        return $uri === $pattern;
    }
}
