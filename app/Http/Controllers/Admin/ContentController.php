<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/** One controller for every content type described in config/admin.php. */
class ContentController extends Controller
{
    public function index(string $resource)
    {
        $config = $this->config($resource);
        $query = $config['model']::query();
        $resource === 'posts' || $resource === 'pages' ? $query->latest('id') : $query->ordered();

        return view('admin.content.index', ['resource' => $resource, 'config' => $config, 'items' => $query->paginate(25)]);
    }

    public function create(string $resource)
    {
        $config = $this->config($resource);

        return view('admin.content.form', ['resource' => $resource, 'config' => $config, 'item' => new $config['model']]);
    }

    public function store(Request $request, string $resource)
    {
        $config = $this->config($resource);

        return $this->save($request, $resource, new $config['model']);
    }

    public function edit(string $resource, int $id)
    {
        $config = $this->config($resource);

        return view('admin.content.form', ['resource' => $resource, 'config' => $config, 'item' => $config['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        return $this->save($request, $resource, $this->config($resource)['model']::findOrFail($id));
    }

    public function destroy(string $resource, int $id)
    {
        $item = $this->config($resource)['model']::findOrFail($id);
        // The footer links to these pages.
        if ($resource === 'pages' && in_array($item->slug, ['privacy', 'terms', 'safeguarding'], true)) {
            return back()->withErrors(['delete' => 'This page is required. Edit or unpublish it instead.']);
        }
        ActivityLog::record('content_deleted', "Deleted from {$resource}: #{$item->id}", $item);
        $item->delete();

        return redirect()->route('admin.content.index', $resource)->with('status', 'Deleted.');
    }

    private function save(Request $request, string $resource, $item)
    {
        $config = $this->config($resource);
        $fields = $config['fields'];

        if (isset($fields['slug'])) {
            $request->merge(['slug' => Str::slug($request->input('slug') ?: $request->input('title'))]);
        }

        $rules = [];
        foreach ($fields as $name => $field) {
            $rules[$name] = match ($field['type']) {
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
                'checkbox' => ['boolean'],
                default => $field['rules'],
            };
            if ($name === 'slug') {
                $rules[$name][] = Rule::unique($item->getTable(), 'slug')->ignore($item->id);
            }
        }
        $data = $request->validate($rules);

        foreach ($fields as $name => $field) {
            if ($field['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }
            if ($field['type'] === 'number') {
                $data[$name] = (int) ($data[$name] ?? 0);
            }
            if ($field['type'] === 'image') {
                unset($data[$name]);
                if ($request->hasFile($name)) {
                    $file = $request->file($name);
                    $filename = Str::random(24).'.'.$file->guessExtension();
                    $file->move(public_path('uploads'), $filename);
                    $data[$name] = 'uploads/'.$filename;
                } elseif ($request->boolean("remove_{$name}")) {
                    $data[$name] = null;
                }
            }
        }
        if ($resource === 'pages' && in_array($item->slug, ['privacy', 'terms', 'safeguarding'], true)) {
            $data['slug'] = $item->slug;
        }
        if ($resource === 'posts' && empty($data['published_at'])) {
            $data['published_at'] = $item->published_at ?? now();
        }

        $item->fill($data)->save();
        ActivityLog::record('content_saved', "Saved in {$resource}: #{$item->id}", $item);

        return redirect()->route('admin.content.index', $resource)->with('status', $config['singular'].' saved.');
    }

    private function config(string $resource): array
    {
        return config("admin.resources.{$resource}") ?? abort(404);
    }
}
