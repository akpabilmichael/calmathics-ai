<?php

namespace App\Http\Controllers\Admin\Time;

use App\Http\Controllers\Controller;
use App\Models\Time\TimePartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        return view('admin.time.partners.index', [
            'partners' => TimePartner::query()->ordered()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        $path = $request->file('logo')->store('time/partners', 'public');

        TimePartner::create([
            'name' => $data['name'],
            'logo_path' => $path,
            'website_url' => $data['website_url'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'Partner logo uploaded.');
    }

    public function update(Request $request, TimePartner $partner): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
        ]);

        if ($request->hasFile('logo')) {
            if (filled($partner->logo_path)) {
                Storage::disk('public')->delete($partner->logo_path);
            }

            $data['logo_path'] = $request->file('logo')->store('time/partners', 'public');
        }

        unset($data['logo']);

        $partner->update([
            'name' => $data['name'],
            'logo_path' => $data['logo_path'] ?? $partner->logo_path,
            'website_url' => $data['website_url'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? false),
            'sort_order' => $data['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'Partner updated.');
    }

    public function destroy(TimePartner $partner): RedirectResponse
    {
        if (filled($partner->logo_path)) {
            Storage::disk('public')->delete($partner->logo_path);
        }

        $partner->delete();

        return back()->with('status', 'Partner removed.');
    }
}
