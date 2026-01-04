<?php
/**
 * Minimal IDE stubs to keep static analyzers quiet in this repo.
 * This file is NOT loaded by Laravel at runtime (not part of Composer autoload).
 */

namespace Illuminate\Support\Facades {
    class Route
    {
        /** @return mixed */
        public static function view(string $uri, string $view, array $data = []) {}

        /** @return mixed */
        public static function get(string $uri, $action = null) {}
    }
}

namespace Illuminate\Contracts\View {
    interface View {}
}

namespace Illuminate\View {
    class Factory
    {
        public function exists(string $view): bool { return true; }
        /** @return \Illuminate\Contracts\View\View */
        public function make(string $view, array $data = [], array $mergeData = []) {}
    }
}

namespace {
    /** @return \Illuminate\View\Factory */
    function view($view = null, array $data = [], array $mergeData = []) {}

    /** @return never */
    function abort(int $code, string $message = '', array $headers = []) {}
}
