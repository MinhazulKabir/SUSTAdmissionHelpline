<div class="stack">
    <x-form-field name="name" label="Restaurant Name" :value="$restaurant->name ?? ''" :required="true" />
    <x-form-field name="address" label="Address" :value="$restaurant->address ?? ''" />
    <x-form-field name="phone" label="Phone" :value="$restaurant->phone ?? ''" />
    <x-form-field name="description" label="Description" type="textarea" :value="$restaurant->description ?? ''" :required="true" />
</div>
