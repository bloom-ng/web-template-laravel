<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class MakeAdminCrud extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:admin-crud {model}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a simple Admin CRUD for a model';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $modelName = $this->argument('model');
        $modelClass = "App\\Models\\{$modelName}";
        
        if (!class_exists($modelClass)) {
            $this->error("Model {$modelName} does not exist!");
            return;
        }

        $tableName = (new $modelClass)->getTable();
        $columns = Schema::getColumnListing($tableName);
        $fillable = (new $modelClass)->getFillable();

        // If fillable is empty (using guarded), try to guess from columns
        if (empty($fillable)) {
             $fillable = array_values(array_diff($columns, ['id', 'created_at', 'updated_at', 'deleted_at', 'email_verified_at', 'remember_token']));
        }

        $this->info("Generating CRUD for {$modelName}...");

        $this->generateController($modelName, $fillable);
        $this->generateViews($modelName, $fillable);
        $this->appendRoutes($modelName);

        $this->info("Admin CRUD for {$modelName} generated successfully!");
    }

    protected function generateController($modelName, $fillable)
    {
        $controllerTemplate = $this->getControllerTemplate($modelName, $fillable);
        $path = app_path("Http/Controllers/Admin");
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }
        File::put("{$path}/{$modelName}Controller.php", $controllerTemplate);
        $this->info("Controller generated.");
    }

    protected function generateViews($modelName, $fillable)
    {
        $kebabName = Str::kebab(Str::plural($modelName));
        $path = resource_path("views/admin/{$kebabName}");
        if (!File::exists($path)) {
            File::makeDirectory($path, 0755, true);
        }

        File::put("{$path}/index.blade.php", $this->getIndexViewTemplate($modelName, $fillable));
        File::put("{$path}/create.blade.php", $this->getCreateViewTemplate($modelName, $fillable));
        File::put("{$path}/edit.blade.php", $this->getEditViewTemplate($modelName, $fillable));
        $this->info("Views generated.");
    }

    protected function appendRoutes($modelName)
    {
        $kebabName = Str::kebab(Str::plural($modelName));
        $controllerClass = "App\\Http\\Controllers\\Admin\\{$modelName}Controller";
        
        $route = "\n// Admin Routes for {$modelName}\nRoute::resource('admin/{$kebabName}', {$controllerClass}::class);\n";

        File::append(base_path('routes/web.php'), $route);
        $this->info("Routes appended.");
    }

    protected function getControllerTemplate($modelName, $fillable)
    {
        $kebabName = Str::kebab(Str::plural($modelName));
        $fillableString = "'" . implode("', '", $fillable) . "'";
        
        return <<<PHP
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\\{$modelName};
use Illuminate\Http\Request;

class {$modelName}Controller extends Controller
{
    public function index()
    {
        \$items = {$modelName}::latest()->paginate(10);
        return view('admin.{$kebabName}.index', compact('items'));
    }

    public function create()
    {
        return view('admin.{$kebabName}.create');
    }

    public function store(Request \$request)
    {
        \$validated = \$request->validate([
            // Add your validation rules here based on fillable
        ]);

        {$modelName}::create(\$request->only([{$fillableString}]));

        return redirect()->route('admin.{$kebabName}.index')->with('success', '{$modelName} created successfully.');
    }

    public function edit({$modelName} \${$kebabName})
    {
        // Fix for resource route parameter binding if it differs from model name convention
        \$item = \${$kebabName}; 
        return view('admin.{$kebabName}.edit', compact('item'));
    }

    public function update(Request \$request, $modelName \$id)
    {
        // \$id might be the model instance if route model binding is working standardly
        // But for resource routes, it's often easiest to just use findOrFail if binding is tricky dynamically
        \$item = \$id;
        
        \$item->update(\$request->only([{$fillableString}]));

        return redirect()->route('admin.{$kebabName}.index')->with('success', '{$modelName} updated successfully.');
    }

    public function destroy($modelName \$id)
    {
        \$id->delete();
        return redirect()->route('admin.{$kebabName}.index')->with('success', '{$modelName} deleted successfully.');
    }
}
PHP;
    }

    protected function getIndexViewTemplate($modelName, $fillable)
    {
        $kebabName = Str::kebab(Str::plural($modelName));
        $headers = '';
        $rows = '';
        foreach (array_slice($fillable, 0, 3) as $field) {
            $headers .= "<th class=\"px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider\">" . Str::title(str_replace('_', ' ', $field)) . "</th>\n";
            $rows .= "<td class=\"px-6 py-4 whitespace-nowrap text-sm text-slate-500\">{{ Str::limit(\$item->$field, 50) }}</td>\n";
        }

        return <<<BLADE
<x-admin-layout>
    <div class="sm:flex sm:items-center">
        <div class="sm:flex-auto">
            <h1 class="text-xl font-semibold text-slate-900">{$modelName}s</h1>
            <p class="mt-2 text-sm text-slate-700">A list of all {$modelName}s.</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <a href="{{ route('admin.{$kebabName}.create') }}" class="inline-flex items-center justify-center rounded-md border border-transparent bg-pink-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-pink-700 focus:outline-none focus:ring-2 focus:ring-pink-500 focus:ring-offset-2 sm:w-auto">Add {$modelName}</a>
        </div>
    </div>
    <div class="mt-8 flex flex-col">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-slate-300">
                        <thead class="bg-slate-50">
                            <tr>
                                {$headers}
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">Edit</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach(\$items as \$item)
                            <tr>
                                {$rows}
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    <a href="{{ route('admin.{$kebabName}.edit', \$item->id) }}" class="text-pink-600 hover:text-pink-900 mr-4">Edit</a>
                                    <form action="{{ route('admin.{$kebabName}.destroy', \$item->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ \$items->links() }}
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
BLADE;
    }

    protected function getCreateViewTemplate($modelName, $fillable)
    {
        $kebabName = Str::kebab(Str::plural($modelName));
        $fields = '';
        
        foreach ($fillable as $field) {
            $label = Str::title(str_replace('_', ' ', $field));
            $type = 'text';
            if (Str::contains($field, 'email')) $type = 'email';
            if (Str::contains($field, 'date')) $type = 'date';
            if ($field === 'content' || $field === 'description' || $field === 'message') {
                $fields .= <<<HTML
                <div class="sm:col-span-2">
                    <label for="{$field}" class="block text-sm font-medium leading-6 text-slate-900">{$label}</label>
                    <div class="mt-2">
                        <textarea name="{$field}" id="{$field}" rows="4" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-pink-600 sm:text-sm sm:leading-6"></textarea>
                    </div>
                </div>

HTML;
            } else {
                $fields .= <<<HTML
                <div class="sm:col-span-2">
                    <label for="{$field}" class="block text-sm font-medium leading-6 text-slate-900">{$label}</label>
                    <div class="mt-2">
                        <input type="{$type}" name="{$field}" id="{$field}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-pink-600 sm:text-sm sm:leading-6">
                    </div>
                </div>

HTML;
            }
        }

        return <<<BLADE
<x-admin-layout>
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-slate-900 sm:truncate sm:text-3xl sm:tracking-tight">Create {$modelName}</h2>
        </div>
    </div>

    <form action="{{ route('admin.{$kebabName}.store') }}" method="POST" class="bg-white shadow-sm ring-1 ring-slate-900/5 sm:rounded-xl md:col-span-2">
        @csrf
        <div class="px-4 py-6 sm:p-8">
            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                {$fields}
            </div>
        </div>
        <div class="flex items-center justify-end gap-x-6 border-t border-slate-900/10 px-4 py-4 sm:px-8">
            <a href="{{ route('admin.{$kebabName}.index') }}" class="text-sm font-semibold leading-6 text-slate-900">Cancel</a>
            <button type="submit" class="rounded-md bg-pink-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pink-600">Save</button>
        </div>
    </form>
</x-admin-layout>
BLADE;
    }

    protected function getEditViewTemplate($modelName, $fillable)
    {
        $kebabName = Str::kebab(Str::plural($modelName));
        $fields = '';
        
        foreach ($fillable as $field) {
            $label = Str::title(str_replace('_', ' ', $field));
            $type = 'text';
            if (Str::contains($field, 'email')) $type = 'email';
            if (Str::contains($field, 'date')) $type = 'date';
            
            if ($field === 'content' || $field === 'description' || $field === 'message') {
                $fields .= <<<HTML
                <div class="sm:col-span-2">
                    <label for="{$field}" class="block text-sm font-medium leading-6 text-slate-900">{$label}</label>
                    <div class="mt-2">
                        <textarea name="{$field}" id="{$field}" rows="4" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-pink-600 sm:text-sm sm:leading-6">{{ \$item->{$field} }}</textarea>
                    </div>
                </div>

HTML;
            } else {
                $fields .= <<<HTML
                <div class="sm:col-span-2">
                    <label for="{$field}" class="block text-sm font-medium leading-6 text-slate-900">{$label}</label>
                    <div class="mt-2">
                        <input type="{$type}" name="{$field}" id="{$field}" value="{{ \$item->{$field} }}" class="block w-full rounded-md border-0 py-1.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-pink-600 sm:text-sm sm:leading-6">
                    </div>
                </div>

HTML;
            }
        }

        return <<<BLADE
<x-admin-layout>
    <div class="md:flex md:items-center md:justify-between mb-8">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-slate-900 sm:truncate sm:text-3xl sm:tracking-tight">Edit {$modelName}</h2>
        </div>
    </div>

    <form action="{{ route('admin.{$kebabName}.update', \$item->id) }}" method="POST" class="bg-white shadow-sm ring-1 ring-slate-900/5 sm:rounded-xl md:col-span-2">
        @csrf
        @method('PUT')
        <div class="px-4 py-6 sm:p-8">
            <div class="grid max-w-2xl grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
                {$fields}
            </div>
        </div>
        <div class="flex items-center justify-end gap-x-6 border-t border-slate-900/10 px-4 py-4 sm:px-8">
            <a href="{{ route('admin.{$kebabName}.index') }}" class="text-sm font-semibold leading-6 text-slate-900">Cancel</a>
            <button type="submit" class="rounded-md bg-pink-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-pink-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-pink-600">Save</button>
        </div>
    </form>
</x-admin-layout>
BLADE;
    }
}
