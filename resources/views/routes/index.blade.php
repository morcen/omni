@extends('omni::layout')

@section('title', 'Routes')

@section('content')
@if($error)
<div class="mb-4 px-4 py-3 rounded border bg-red-900 border-red-700 text-red-200 text-sm">
    {{ $error }}
</div>
@endif
<div x-data="routesApp()" x-cloak>

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-semibold text-white">Routes</h1>
            <p class="text-sm text-gray-400 mt-0.5">
                <span x-text="filtered.length"></span> of <span x-text="routes.length"></span> routes
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button @click="runAction('{{ route('omni.routes.cache') }}')"
                    :disabled="loading"
                    class="px-3 py-1.5 text-sm font-medium rounded border border-gray-700 bg-gray-800 hover:bg-gray-700 text-gray-200 disabled:opacity-50 transition-colors">
                Cache Routes
            </button>
            <button @click="runAction('{{ route('omni.routes.clear') }}')"
                    :disabled="loading"
                    class="px-3 py-1.5 text-sm font-medium rounded border border-gray-700 bg-gray-800 hover:bg-gray-700 text-gray-200 disabled:opacity-50 transition-colors">
                Clear Cache
            </button>
        </div>
    </div>

    {{-- Toast --}}
    <div x-show="toast.visible"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         :class="toast.success ? 'bg-green-900 border-green-700 text-green-200' : 'bg-red-900 border-red-700 text-red-200'"
         class="mb-4 px-4 py-3 rounded border text-sm font-medium">
        <span x-text="toast.message"></span>
    </div>

    {{-- Filter bar --}}
    <div class="space-y-2 mb-4">
        <div class="flex gap-2">
            <div class="relative flex-1">
                <input type="text"
                       x-model="query"
                       @keydown.enter.prevent="applyFilter"
                       placeholder="--method=GET --name=users --path=api/v1 --middleware=auth …"
                       class="w-full bg-gray-900 border border-gray-700 rounded px-3 py-2 pr-8 text-sm font-mono text-gray-100 placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <button x-show="query"
                        @click="query = ''; applyFilter()"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-600 hover:text-gray-400 transition-colors text-lg leading-none"
                        title="Clear">×</button>
            </div>
            <button @click="applyFilter"
                    class="px-4 py-2 text-sm font-medium rounded border border-gray-700 bg-gray-800 hover:bg-gray-700 text-gray-200 transition-colors shrink-0">
                Filter
            </button>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <span class="text-xs text-gray-600 mr-1">Vendor:</span>
            <button @click="exceptVendor = !exceptVendor; if (exceptVendor) onlyVendor = false"
                    :class="exceptVendor ? 'bg-gray-700 text-gray-200 border-gray-600' : 'bg-transparent text-gray-500 border-gray-700 hover:border-gray-600 hover:text-gray-400'"
                    class="px-2.5 py-1 rounded border text-xs font-medium transition-colors">
                --except-vendor
            </button>
            <button @click="onlyVendor = !onlyVendor; if (onlyVendor) exceptVendor = false"
                    :class="onlyVendor ? 'bg-gray-700 text-gray-200 border-gray-600' : 'bg-transparent text-gray-500 border-gray-700 hover:border-gray-600 hover:text-gray-400'"
                    class="px-2.5 py-1 rounded border text-xs font-medium transition-colors">
                --only-vendor
            </button>
            <span x-show="hasActiveFilters"
                  class="text-xs text-gray-600 ml-auto cursor-pointer hover:text-gray-400 transition-colors"
                  @click="resetFilters">
                Reset filters
            </span>
        </div>
    </div>

    {{-- Table --}}
    <div class="rounded-lg border border-gray-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-gray-900 text-gray-400 text-xs uppercase tracking-wider">
                        <th class="px-4 py-3 text-left font-medium w-36">Method</th>
                        <th class="px-4 py-3 text-left font-medium">URI</th>
                        <th class="px-4 py-3 text-left font-medium hidden md:table-cell">Name</th>
                        <th class="px-4 py-3 text-left font-medium hidden lg:table-cell">Action</th>
                        <th class="px-4 py-3 text-left font-medium hidden xl:table-cell">Middleware</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    <template x-if="filtered.length === 0">
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-500 text-sm">
                                No routes match your filters.
                            </td>
                        </tr>
                    </template>
                    <template x-for="(route, index) in filtered" :key="index">
                        <tr class="hover:bg-gray-900/50 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    <template x-for="m in route.method.split('|')" :key="m">
                                        <span :class="methodColor(m)"
                                              class="inline-block px-1.5 py-0.5 rounded text-xs font-bold"
                                              x-text="m"></span>
                                    </template>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-gray-200" x-text="route.uri"></td>
                            <td class="px-4 py-3 text-gray-400 hidden md:table-cell break-all" x-text="route.name || '—'"></td>
                            <td class="px-4 py-3 font-mono text-gray-400 text-xs hidden lg:table-cell break-all" x-text="route.action"></td>
                            <td class="px-4 py-3 text-gray-500 text-xs hidden xl:table-cell break-all" x-text="route.middleware || '—'"></td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function routesApp() {
    return {
        routes: @json($routes),
        query: '',
        activeFlags: {},
        exceptVendor: true,
        onlyVendor: false,
        loading: false,
        toast: { visible: false, success: true, message: '' },

        get hasActiveFilters() {
            return this.query !== '' || Object.keys(this.activeFlags).length > 0 || this.exceptVendor || this.onlyVendor;
        },

        get filtered() {
            const f = this.activeFlags;

            return this.routes.filter(route => {
                // --except-vendor / --only-vendor
                if (this.exceptVendor && route.is_vendor) return false;
                if (this.onlyVendor && !route.is_vendor) return false;

                // --method=GET,POST
                if (f.method) {
                    const allowed = f.method.toUpperCase().split(',').map(s => s.trim());
                    if (!allowed.some(m => route.method.split('|').includes(m))) return false;
                }

                // --name=foo
                if (f.name && !(route.name ?? '').toLowerCase().includes(f.name.toLowerCase())) return false;

                // --action=Controller
                if (f.action && !(route.action ?? '').toLowerCase().includes(f.action.toLowerCase())) return false;

                // --middleware=auth
                if (f.middleware && !(route.middleware ?? '').toLowerCase().includes(f.middleware.toLowerCase())) return false;

                // --domain=example.com
                if (f.domain && !route.domain.toLowerCase().includes(f.domain.toLowerCase())) return false;

                // --path=api
                if (f.path && !route.uri.toLowerCase().includes(f.path.toLowerCase())) return false;

                // --except-path=api
                if (f['except-path'] && route.uri.toLowerCase().includes(f['except-path'].toLowerCase())) return false;

                // free-text (anything left after flags are stripped)
                if (f._query) {
                    const q = f._query.toLowerCase();
                    const searchable = [route.method, route.uri, route.name, route.action, route.middleware, route.domain];
                    if (!searchable.some(v => v.toLowerCase().includes(q))) return false;
                }

                return true;
            });
        },

        applyFilter() {
            this.activeFlags = this.parseFlags(this.query);
            this.syncToUrl();
        },

        parseFlags(input) {
            const flags = {};
            const flagRegex = /--(\w[\w-]*)(?:=(\S+))?/g;
            let remaining = input;
            let match;

            while ((match = flagRegex.exec(input)) !== null) {
                const [full, flag, value] = match;
                remaining = remaining.replace(full, '').trim();
                if (value !== undefined) {
                    flags[flag] = value;
                }
            }

            const leftover = remaining.trim();
            if (leftover) flags._query = leftover;

            return flags;
        },

        syncToUrl() {
            const params = new URLSearchParams();

            if (this.query) params.set('q', this.query);
            if (!this.exceptVendor) params.set('except_vendor', '0');
            if (this.onlyVendor)    params.set('only_vendor', '1');

            const qs = params.toString();
            history.replaceState(null, '', window.location.pathname + (qs ? '?' + qs : ''));
        },

        resetFilters() {
            this.query = '';
            this.activeFlags = {};
            this.exceptVendor = true;
            this.onlyVendor = false;
            history.replaceState(null, '', window.location.pathname);
        },

        methodColor(method) {
            const colors = {
                GET:     'bg-blue-900 text-blue-300',
                POST:    'bg-green-900 text-green-300',
                PUT:     'bg-yellow-900 text-yellow-300',
                PATCH:   'bg-orange-900 text-orange-300',
                DELETE:  'bg-red-900 text-red-300',
                HEAD:    'bg-gray-800 text-gray-400',
                OPTIONS: 'bg-purple-900 text-purple-300',
            };
            return colors[method] ?? 'bg-gray-800 text-gray-400';
        },

        async runAction(url) {
            this.loading = true;
            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                    },
                });
                const data = await res.json();
                this.showToast(data.success, data.output || (data.success ? 'Done.' : 'Failed.'));
            } catch (e) {
                this.showToast(false, 'Request failed.');
            } finally {
                this.loading = false;
            }
        },

        showToast(success, message) {
            this.toast = { visible: true, success, message };
            setTimeout(() => { this.toast.visible = false; }, 4000);
        },

        init() {
            const params = new URLSearchParams(window.location.search);

            if (params.has('q'))             this.query        = params.get('q');
            if (params.get('except_vendor') === '0') this.exceptVendor = false;
            if (params.get('only_vendor')   === '1') { this.onlyVendor = true; this.exceptVendor = false; }

            this.applyFilter();

            // Keep URL in sync whenever the vendor toggles change.
            this.$watch('exceptVendor', () => this.syncToUrl());
            this.$watch('onlyVendor',   () => this.syncToUrl());
        },
    };
}
</script>
@endsection
