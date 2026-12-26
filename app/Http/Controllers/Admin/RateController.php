<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Promo;
use App\Models\RateHistory;
use App\Models\RatePlan;
use App\Models\RateSeason;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RateController extends Controller
{
    /**
     * Rate fields tracked in the change history.
     *
     * @var array<int,string>
     */
    protected const TRACKED_FIELDS = ['base_nightly', 'weekend_nightly', 'tax_percent'];

    public function index(): View
    {
        $plan = RatePlan::current();

        return view('admin.rates.index', [
            'plan' => $plan,
            'plans' => RatePlan::orderByDesc('is_default')->orderBy('name')->get(),
            'seasons' => $plan ? $plan->seasons()->get() : collect(),
            'promos' => Promo::orderByDesc('active')->orderBy('code')->get(),
            'histories' => RateHistory::with('user')->latest()->limit(30)->get(),
            'extraServices' => json_decode((string) setting('rate_extra_services', '[]'), true) ?: [],
        ]);
    }

    public function storePlan(Request $request): RedirectResponse
    {
        $data = $this->validatedPlan($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        $plan = RatePlan::create($data);

        if ($data['is_default']) {
            RatePlan::whereKeyNot($plan->getKey())->update(['is_default' => false]);
        }

        $this->recordHistory($plan, [
            'base_nightly' => [null, (string) $plan->base_nightly],
            'weekend_nightly' => [null, (string) $plan->weekend_nightly],
            'tax_percent' => [null, (string) $plan->tax_percent],
        ]);

        $this->saveExtraServices($request);

        audit_log('rates.plan_created', $plan, 'Created rate plan '.$plan->name);

        return redirect()->route('admin.rates.index')->with('success', 'Rate plan created.');
    }

    public function updatePlan(Request $request, RatePlan $plan): RedirectResponse
    {
        $data = $this->validatedPlan($request);

        $previous = collect(self::TRACKED_FIELDS)
            ->mapWithKeys(fn ($field) => [$field => (string) $plan->{$field}])
            ->all();

        $plan->fill($data);
        $plan->save();

        if ($data['is_default']) {
            RatePlan::whereKeyNot($plan->getKey())->update(['is_default' => false]);
        }

        $changes = [];
        foreach (self::TRACKED_FIELDS as $field) {
            $new = (string) $plan->{$field};
            if (($previous[$field] ?? null) !== $new) {
                $changes[$field] = [$previous[$field] ?? null, $new];
            }
        }

        if ($changes) {
            $this->recordHistory($plan, $changes);
        }

        $this->saveExtraServices($request);

        audit_log('rates.plan_updated', $plan, 'Updated rate plan '.$plan->name);

        return redirect()->route('admin.rates.index')->with('success', 'Rate plan updated.');
    }

    public function destroyPlan(RatePlan $plan): RedirectResponse
    {
        if ($plan->is_default || RatePlan::current()?->is($plan)) {
            return redirect()->route('admin.rates.index')
                ->with('error', 'The default rate plan cannot be deleted.');
        }

        audit_log('rates.plan_deleted', $plan, 'Deleted rate plan '.$plan->name);
        $plan->delete();

        return redirect()->route('admin.rates.index')->with('success', 'Rate plan deleted.');
    }

    public function storeSeason(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rate_plan_id' => ['nullable', 'integer', 'exists:rate_plans,id'],
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'nightly_rate' => ['required', 'numeric', 'min:0'],
            'min_nights' => ['nullable', 'integer', 'min:1', 'max:255'],
            'priority' => ['nullable', 'integer', 'min:0', 'max:255'],
            'active' => ['nullable', 'boolean'],
        ]);

        $data['rate_plan_id'] = $data['rate_plan_id'] ?? RatePlan::current()?->id;

        if (! $data['rate_plan_id']) {
            return back()->withInput()->with('error', 'Create a rate plan before adding seasons.');
        }

        $data['min_nights'] = $data['min_nights'] ?? 1;
        $data['priority'] = $data['priority'] ?? 0;
        $data['active'] = $request->boolean('active', true);

        $season = RateSeason::create($data);

        audit_log('rates.season_created', $season, 'Created season '.$season->name);

        return redirect()->route('admin.rates.index')->with('success', 'Season added.');
    }

    public function destroySeason(RateSeason $season): RedirectResponse
    {
        audit_log('rates.season_deleted', $season, 'Deleted season '.$season->name);
        $season->delete();

        return redirect()->route('admin.rates.index')->with('success', 'Season removed.');
    }

    public function storePromo(Request $request): RedirectResponse
    {
        $request->merge(['code' => Str::upper((string) $request->input('code'))]);
        $data = $this->validatedPromo($request);
        $promo = Promo::create($data);

        audit_log('rates.promo_created', $promo, 'Created promo '.$promo->code);

        return redirect()->route('admin.rates.index')->with('success', 'Promo code added.');
    }

    public function updatePromo(Request $request, Promo $promo): RedirectResponse
    {
        $request->merge(['code' => Str::upper((string) $request->input('code'))]);
        $data = $this->validatedPromo($request, $promo);

        $promo->update($data);

        audit_log('rates.promo_updated', $promo, 'Updated promo '.$promo->code);

        return redirect()->route('admin.rates.index')->with('success', 'Promo code updated.');
    }

    public function destroyPromo(Promo $promo): RedirectResponse
    {
        audit_log('rates.promo_deleted', $promo, 'Deleted promo '.$promo->code);
        $promo->delete();

        return redirect()->route('admin.rates.index')->with('success', 'Promo code removed.');
    }

    /**
     * @return array<string,mixed>
     */
    protected function validatedPlan(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'base_nightly' => ['required', 'numeric', 'min:0'],
            'weekend_nightly' => ['nullable', 'numeric', 'min:0'],
            'cleaning_fee' => ['nullable', 'numeric', 'min:0'],
            'extra_guest_fee' => ['nullable', 'numeric', 'min:0'],
            'extra_guest_after' => ['nullable', 'integer', 'min:0', 'max:255'],
            'max_guests' => ['nullable', 'integer', 'min:1', 'max:255'],
            'tax_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'long_stay_discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'long_stay_min_nights' => ['nullable', 'integer', 'min:0', 'max:255'],
            'currency' => ['required', 'string', 'max:8'],
            'is_default' => ['nullable', 'boolean'],
            'active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['weekend_nightly'] = $data['weekend_nightly'] ?? 0;
        $data['cleaning_fee'] = $data['cleaning_fee'] ?? 0;
        $data['extra_guest_fee'] = $data['extra_guest_fee'] ?? 0;
        $data['extra_guest_after'] = $data['extra_guest_after'] ?? 4;
        $data['max_guests'] = $data['max_guests'] ?? 8;
        $data['tax_percent'] = $data['tax_percent'] ?? 0;
        $data['long_stay_discount_percent'] = $data['long_stay_discount_percent'] ?? 0;
        $data['long_stay_min_nights'] = $data['long_stay_min_nights'] ?? 7;
        $data['is_default'] = $request->boolean('is_default');
        $data['active'] = $request->boolean('active');

        return $data;
    }

    /**
     * @return array<string,mixed>
     */
    protected function validatedPromo(Request $request, ?Promo $promo = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', Rule::unique('promos', 'code')->ignore($promo?->getKey())],
            'type' => ['required', Rule::in(['percent', 'fixed'])],
            'value' => ['required', 'numeric', 'min:0'],
            'valid_from' => ['nullable', 'date'],
            'valid_to' => ['nullable', 'date', 'after_or_equal:valid_from'],
            'min_nights' => ['nullable', 'integer', 'min:1', 'max:255'],
            'usage_limit' => ['nullable', 'integer', 'min:0'],
            'active' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['min_nights'] = $data['min_nights'] ?? 1;
        $data['active'] = $request->boolean('active', true);

        return $data;
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'rate-plan';
        $slug = $base;
        $suffix = 1;

        while (RatePlan::where('slug', $slug)->exists()) {
            $slug = $base.'-'.(++$suffix);
        }

        return $slug;
    }

    /**
     * @param  array<string,array{0:?string,1:?string}>  $changes
     */
    protected function recordHistory(RatePlan $plan, array $changes): void
    {
        $userId = auth()->id();

        foreach ($changes as $field => [$old, $new]) {
            RateHistory::create([
                'rateable_type' => $plan->getMorphClass(),
                'rateable_id' => $plan->getKey(),
                'field' => $field,
                'old_value' => $old,
                'new_value' => $new,
                'user_id' => $userId,
            ]);
        }
    }

    protected function saveExtraServices(Request $request): void
    {
        if (! $request->has('extra_services')) {
            return;
        }

        $names = (array) $request->input('extra_services.name', []);
        $prices = (array) $request->input('extra_services.price', []);

        $list = [];
        foreach ($names as $index => $name) {
            $name = trim((string) $name);
            if ($name === '') {
                continue;
            }
            $list[] = ['name' => $name, 'price' => (float) ($prices[$index] ?? 0)];
        }

        Setting::set('rate_extra_services', json_encode($list), 'rates');
    }
}
