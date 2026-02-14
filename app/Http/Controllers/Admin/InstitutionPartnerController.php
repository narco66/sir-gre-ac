<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class InstitutionPartnerController extends Controller
{
    public function index(Request $request): View
    {
        $institutions = Institution::query()
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'short_name', 'code']);

        if (!Schema::hasTable('institution_partners')) {
            return view('admin.settings.institution-partners.index', [
                'institutions' => $institutions,
                'partnerships' => collect(),
                'missingTable' => true,
            ]);
        }

        $query = DB::table('institution_partners as ip')
            ->join('institutions as i1', 'i1.id', '=', 'ip.institution_id')
            ->join('institutions as i2', 'i2.id', '=', 'ip.partner_institution_id')
            ->select([
                'ip.id',
                'ip.institution_id',
                'ip.partner_institution_id',
                'ip.is_active',
                'ip.created_at',
                'i1.name as institution_name',
                'i2.name as partner_name',
            ])
            ->orderByDesc('ip.created_at');

        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('i1.name', 'ilike', "%{$search}%")
                    ->orWhere('i2.name', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('institution_id')) {
            $institutionId = (int) $request->integer('institution_id');
            $query->where(function ($builder) use ($institutionId) {
                $builder
                    ->where('ip.institution_id', $institutionId)
                    ->orWhere('ip.partner_institution_id', $institutionId);
            });
        }

        $partnerships = $query->paginate(20)->withQueryString();

        return view('admin.settings.institution-partners.index', [
            'institutions' => $institutions,
            'partnerships' => $partnerships,
            'missingTable' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (!Schema::hasTable('institution_partners')) {
            return back()->with('error', 'La table institution_partners est absente. Lancez les migrations.');
        }

        $validated = $request->validate([
            'institution_id' => ['required', 'integer', 'exists:institutions,id', 'different:partner_institution_id'],
            'partner_institution_id' => ['required', 'integer', 'exists:institutions,id', 'different:institution_id'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'institution_id.different' => 'Une institution ne peut pas être partenaire d\'elle-même.',
            'partner_institution_id.different' => 'Une institution ne peut pas être partenaire d\'elle-même.',
        ]);

        $institutionId = (int) $validated['institution_id'];
        $partnerInstitutionId = (int) $validated['partner_institution_id'];
        $isActive = (bool) ($validated['is_active'] ?? true);

        [$left, $right] = $this->canonicalPair($institutionId, $partnerInstitutionId);

        $existing = DB::table('institution_partners')
            ->where('institution_id', $left)
            ->where('partner_institution_id', $right)
            ->first();

        if ($existing) {
            DB::table('institution_partners')
                ->where('id', $existing->id)
                ->update([
                    'is_active' => $isActive,
                    'updated_at' => now(),
                ]);

            return redirect()
                ->route('admin.settings.institution-partners.index')
                ->with('success', 'Partenariat mis à jour.');
        }

        DB::table('institution_partners')->insert([
            'institution_id' => $left,
            'partner_institution_id' => $right,
            'is_active' => $isActive,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.settings.institution-partners.index')
            ->with('success', 'Partenariat ajouté avec succès.');
    }

    public function toggle(int $partnershipId): RedirectResponse
    {
        if (!Schema::hasTable('institution_partners')) {
            return back()->with('error', 'La table institution_partners est absente. Lancez les migrations.');
        }

        $partnership = DB::table('institution_partners')->where('id', $partnershipId)->first();

        abort_unless($partnership, 404);

        DB::table('institution_partners')
            ->where('id', $partnershipId)
            ->update([
                'is_active' => !$partnership->is_active,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.settings.institution-partners.index')
            ->with('success', 'Statut du partenariat mis à jour.');
    }

    public function destroy(int $partnershipId): RedirectResponse
    {
        if (!Schema::hasTable('institution_partners')) {
            return back()->with('error', 'La table institution_partners est absente. Lancez les migrations.');
        }

        DB::table('institution_partners')->where('id', $partnershipId)->delete();

        return redirect()
            ->route('admin.settings.institution-partners.index')
            ->with('success', 'Partenariat supprimé.');
    }

    private function canonicalPair(int $institutionId, int $partnerInstitutionId): array
    {
        return $institutionId <= $partnerInstitutionId
            ? [$institutionId, $partnerInstitutionId]
            : [$partnerInstitutionId, $institutionId];
    }
}
