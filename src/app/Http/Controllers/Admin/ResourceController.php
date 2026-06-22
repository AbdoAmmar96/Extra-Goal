<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    private function cfg(string $resource): array
    {
        $cfg = config("admin.resources.$resource");
        abort_unless($cfg, 404);
        $cfg['slug'] = $resource;
        return $cfg;
    }

    public function index(string $resource)
    {
        $cfg = $this->cfg($resource);
        $model = $cfg['model'];
        $query = $model::query();
        foreach ($cfg['columns'] as $col) {
            if (str_contains($col['key'], '.')) {
                $query->with(Str::before($col['key'], '.'));
            }
        }
        $items = $query->latest('id')->paginate(20);
        return view('admin.resource.index', compact('resource', 'cfg', 'items'));
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);
        $item = new $cfg['model'];
        $options = $this->options($cfg);
        return view('admin.resource.form', compact('resource', 'cfg', 'item', 'options'));
    }

    public function store(string $resource, Request $request)
    {
        $cfg = $this->cfg($resource);
        $data = $this->persist($request, $cfg);
        $cfg['model']::create($data);
        return redirect()->route('admin.resource.index', $resource)->with('ok', 'تمت الإضافة بنجاح');
    }

    public function edit(string $resource, $id)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);
        $options = $this->options($cfg);
        return view('admin.resource.form', compact('resource', 'cfg', 'item', 'options'));
    }

    public function update(string $resource, $id, Request $request)
    {
        $cfg = $this->cfg($resource);
        $item = $cfg['model']::findOrFail($id);
        $data = $this->persist($request, $cfg);
        $item->update($data);
        return redirect()->route('admin.resource.index', $resource)->with('ok', 'تم التحديث بنجاح');
    }

    public function destroy(string $resource, $id)
    {
        $cfg = $this->cfg($resource);
        $cfg['model']::findOrFail($id)->delete();
        return back()->with('ok', 'تم الحذف بنجاح');
    }

    private function options(array $cfg): array
    {
        $out = [];
        foreach ($cfg['fields'] as $f) {
            if (($f['type'] ?? '') !== 'select') continue;
            if (isset($f['options_model'])) {
                $m = $f['options_model'];
                $label = $f['option_label'] ?? 'name';
                $out[$f['name']] = $m::orderBy($label)->pluck($label, 'id')->toArray();
            } elseif (isset($f['options'])) {
                $out[$f['name']] = $f['options'];
            }
        }
        return $out;
    }

    private function persist(Request $request, array $cfg): array
    {
        // build validation rules
        $rules = [];
        foreach ($cfg['fields'] as $f) {
            $type = $f['type'] ?? 'text';
            if (in_array($type, ['image', 'images', 'toggle'])) continue;
            $r = empty($f['required']) ? ['nullable'] : ['required'];
            if ($type === 'email') $r[] = 'email';
            if ($type === 'number') $r[] = 'numeric';
            $rules[$f['name']] = $r;
        }
        $request->validate($rules);

        $data = [];
        foreach ($cfg['fields'] as $f) {
            $name = $f['name'];
            $type = $f['type'] ?? 'text';
            $dir = $f['dir'] ?? $name;

            if ($type === 'toggle') {
                $data[$name] = $request->boolean($name);
            } elseif ($type === 'image') {
                if ($request->hasFile($name)) {
                    $data[$name] = $request->file($name)->store($dir, 'public');
                }
            } elseif ($type === 'images') {
                if ($request->hasFile($name)) {
                    $data[$name] = collect($request->file($name))
                        ->map(fn ($file) => $file->store($dir, 'public'))->all();
                }
            } else {
                $v = $request->input($name);
                $data[$name] = ($v === '') ? null : $v;
            }
        }
        return $data;
    }
}
