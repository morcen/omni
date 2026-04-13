@extends('omni::make.layout')

@section('title', 'Make — Model')

@section('make-content')
<div x-data="makeModelApp()" x-cloak>

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-white">Make Model</h1>
        <p class="text-sm text-gray-400 mt-0.5">Scaffold a new Eloquent model and its related classes.</p>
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
         class="mb-4 px-4 py-3 rounded border text-sm font-medium whitespace-pre-wrap"
         style="display: none;">
        <span x-text="toast.message"></span>
    </div>

    <div class="space-y-4">

        {{-- Model name --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Model Name</p>
            <input type="text"
                   x-model="form.name"
                   placeholder="e.g. Post or Blog/Post"
                   class="w-full bg-gray-800 border border-gray-700 rounded px-3 py-2 text-sm font-mono text-gray-100 placeholder-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            <p class="text-xs text-gray-600 mt-2">Supports namespaced names like <span class="font-mono">Blog/Post</span>.</p>
        </div>

        <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
            {{-- Quick preset --}}
            <div class="h-full bg-gray-900 border border-gray-800 rounded-lg p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Quick Preset</p>
                <button @click="applyAll"
                        :class="form.all ? 'bg-gray-700 text-white border-gray-600' : 'bg-transparent text-gray-400 border-gray-700 hover:border-gray-600 hover:text-gray-300'"
                        class="px-3 py-4 rounded border text-lg font-medium transition-colors w-full">
                    <span class="font-mono text-xs mr-1.5 opacity-60">-a</span> All 
                </button>
                <span class="text-xs text-gray-500 mt-0.5">Generate migration, seeder, factory, policy, resource controller &amp; form requests</span>
            </div>

            {{-- Related files --}}
            <div class="h-full bg-gray-900 border border-gray-800 rounded-lg p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Generate Related Files</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    <template x-for="opt in relatedOptions" :key="opt.key">
                        <label class="flex items-start gap-2.5 cursor-pointer select-none group"
                               :class="form.all ? 'opacity-40 pointer-events-none' : ''">
                            <div class="mt-0.5 flex-shrink-0">
                                <input type="checkbox"
                                       :checked="form[opt.key] || form.all"
                                       @change="form[opt.key] = $event.target.checked"
                                       :disabled="form.all"
                                       class="w-3.5 h-3.5 rounded border-gray-600 bg-gray-800 text-blue-500 focus:ring-blue-500 focus:ring-offset-gray-900">
                            </div>
                            <div>
                                <span class="text-sm text-gray-200 group-hover:text-white transition-colors" x-text="opt.label"></span>
                                <span class="ml-1.5 font-mono text-xs text-gray-600" x-text="opt.flag"></span>
                                <p class="text-xs text-gray-500 mt-0.5" x-text="opt.description"></p>
                            </div>
                        </label>
                    </template>
                </div>
            </div>
        </div>

        {{-- Controller options (only relevant when controller or all) --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5"
             :class="(!form.controller && !form.all) ? 'opacity-50' : ''">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-1">Controller Type</p>
            <p class="text-xs text-gray-600 mb-4">Only applies when a controller is generated.</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="opt in controllerTypeOptions" :key="opt.key">
                    <button @click="toggleControllerType(opt.key)"
                            :disabled="!form.controller && !form.all"
                            :class="form[opt.key] ? 'bg-gray-700 text-white border-gray-600' : 'bg-transparent text-gray-400 border-gray-700 hover:border-gray-600 hover:text-gray-300'"
                            class="px-3 py-1.5 rounded border text-sm font-medium transition-colors disabled:cursor-not-allowed">
                        <span class="font-mono text-xs mr-1.5 opacity-60" x-text="opt.flag"></span>
                        <span x-text="opt.label"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Model type --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Model Type</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="opt in modelTypeOptions" :key="opt.key">
                    <button @click="toggleModelType(opt.key)"
                            :class="form[opt.key] ? 'bg-gray-700 text-white border-gray-600' : 'bg-transparent text-gray-400 border-gray-700 hover:border-gray-600 hover:text-gray-300'"
                            class="px-3 py-1.5 rounded border text-sm font-medium transition-colors">
                        <span class="font-mono text-xs mr-1.5 opacity-60" x-text="opt.flag"></span>
                        <span x-text="opt.label"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Tests --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Test Suite</p>
            <div class="flex flex-wrap gap-2">
                <template x-for="opt in testOptions" :key="opt.key">
                    <button @click="toggleTest(opt.key)"
                            :class="form[opt.key] ? 'bg-gray-700 text-white border-gray-600' : 'bg-transparent text-gray-400 border-gray-700 hover:border-gray-600 hover:text-gray-300'"
                            class="px-3 py-1.5 rounded border text-sm font-medium transition-colors">
                        <span class="font-mono text-xs mr-1.5 opacity-60" x-text="opt.flag"></span>
                        <span x-text="opt.label"></span>
                    </button>
                </template>
            </div>
        </div>

        {{-- Other --}}
        <div class="bg-gray-900 border border-gray-800 rounded-lg p-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 mb-4">Other</p>
            <label class="flex items-start gap-2.5 cursor-pointer select-none group w-fit">
                <div class="mt-0.5">
                    <input type="checkbox"
                           x-model="form.force"
                           class="w-3.5 h-3.5 rounded border-gray-600 bg-gray-800 text-blue-500 focus:ring-blue-500 focus:ring-offset-gray-900">
                </div>
                <div>
                    <span class="text-sm text-gray-200 group-hover:text-white transition-colors">Force</span>
                    <span class="ml-1.5 font-mono text-xs text-gray-600">--force</span>
                    <p class="text-xs text-gray-500 mt-0.5">Overwrite the model class if it already exists.</p>
                </div>
            </label>
        </div>

        {{-- Preview & Generate --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
            <p class="text-xs font-mono text-gray-600" x-text="commandPreview"></p>
            <button @click="generate"
                    :disabled="loading || !form.name.trim()"
                    class="px-4 py-2 text-sm font-medium rounded border border-blue-700 bg-blue-800 hover:bg-blue-700 text-blue-100 disabled:opacity-50 disabled:cursor-not-allowed transition-colors shrink-0">
                <span x-show="!loading">Generate Model</span>
                <span x-show="loading">Generating…</span>
            </button>
        </div>

    </div>
</div>

<script>
function makeModelApp() {
    return {
        loading: false,
        toast: { visible: false, success: false, message: '' },
        form: {
            name: '',
            all: false,
            controller: false,
            factory: false,
            force: false,
            migration: false,
            morph_pivot: false,
            policy: false,
            seed: false,
            pivot: false,
            resource: false,
            api: false,
            requests: false,
            test: false,
            pest: false,
            phpunit: false,
        },

        relatedOptions: [
            { key: 'migration',  flag: '-m',  label: 'Migration',   description: 'Create a new migration file for the model.' },
            { key: 'controller', flag: '-c',  label: 'Controller',  description: 'Create a new controller for the model.' },
            { key: 'factory',    flag: '-f',  label: 'Factory',     description: 'Create a new factory for the model.' },
            { key: 'seed',       flag: '-s',  label: 'Seeder',      description: 'Create a new seeder for the model.' },
            { key: 'policy',     flag: '--policy', label: 'Policy', description: 'Create a new policy for the model.' },
            { key: 'requests',   flag: '-R',  label: 'Form Requests', description: 'Create new form request classes for the resource controller.' },
        ],

        controllerTypeOptions: [
            { key: 'resource', flag: '-r', label: 'Resource' },
            { key: 'api',      flag: '--api', label: 'API Resource' },
        ],

        modelTypeOptions: [
            { key: 'pivot',       flag: '-p',         label: 'Pivot' },
            { key: 'morph_pivot', flag: '--morph-pivot', label: 'Morph Pivot' },
        ],

        testOptions: [
            { key: 'test',    flag: '--test',    label: 'Test' },
            { key: 'pest',    flag: '--pest',    label: 'Pest' },
            { key: 'phpunit', flag: '--phpunit', label: 'PHPUnit' },
        ],

        applyAll() {
            this.form.all = !this.form.all;
            if (this.form.all) {
                ['controller','factory','migration','policy','seed','pivot','morph_pivot','resource','api','requests','test','pest','phpunit'].forEach(k => this.form[k] = false);
            }
        },

        toggleControllerType(key) {
            if (!this.form.controller && !this.form.all) return;
            const other = key === 'resource' ? 'api' : 'resource';
            this.form[key] = !this.form[key];
            if (this.form[key]) this.form[other] = false;
        },

        toggleModelType(key) {
            const other = key === 'pivot' ? 'morph_pivot' : 'pivot';
            this.form[key] = !this.form[key];
            if (this.form[key]) this.form[other] = false;
        },

        toggleTest(key) {
            const others = ['test', 'pest', 'phpunit'].filter(k => k !== key);
            this.form[key] = !this.form[key];
            if (this.form[key]) others.forEach(k => this.form[k] = false);
        },

        get commandPreview() {
            if (!this.form.name.trim()) return 'php artisan make:model …';
            let parts = ['php artisan make:model', this.form.name.trim()];
            const map = {
                all: '--all', controller: '--controller', factory: '--factory',
                force: '--force', migration: '--migration', morph_pivot: '--morph-pivot',
                policy: '--policy', seed: '--seed', pivot: '--pivot',
                resource: '--resource', api: '--api', requests: '--requests',
                test: '--test', pest: '--pest', phpunit: '--phpunit',
            };
            for (const [k, flag] of Object.entries(map)) {
                if (this.form[k]) parts.push(flag);
            }
            return parts.join(' ');
        },

        showToast(success, message) {
            this.toast = { visible: true, success, message };
            setTimeout(() => this.toast.visible = false, 6000);
        },

        async generate() {
            if (!this.form.name.trim() || this.loading) return;

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
            if (!csrfToken) {
                this.showToast(false, 'CSRF token not found. Ensure the layout includes <meta name="csrf-token">.');
                return;
            }

            this.loading = true;
            this.toast.visible = false;

            try {
                const res = await fetch('{{ route('omni.make.model.generate') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                this.showToast(data.success, data.output || (data.success ? 'Model generated successfully.' : 'Something went wrong.'));
            } catch (e) {
                this.showToast(false, 'Request failed: ' + e.message);
            } finally {
                this.loading = false;
            }
        },
    };
}
</script>
@endsection
