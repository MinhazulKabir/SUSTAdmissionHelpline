<div class="stack">
    <x-form-field name="title" label="Title" :value="$emergencyInfo->title ?? ''" :required="true" />
    <x-form-field name="category" label="Category" :value="$emergencyInfo->category ?? ''" placeholder="e.g. Emergency, Police, Medical, Admission Tip" />
    <x-form-field name="phone" label="Phone / Hotline" :value="$emergencyInfo->phone ?? ''" placeholder="e.g. 999 or 01320-069998" />
    <x-form-field name="description" label="Details" type="textarea" :value="$emergencyInfo->description ?? ''" :required="true" />
</div>
