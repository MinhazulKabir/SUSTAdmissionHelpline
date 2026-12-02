<div class="stack">
    <x-form-field name="name" label="Hotel Name" :value="$hotel->name ?? ''" :required="true" />
    <x-form-field name="address" label="Address" :value="$hotel->address ?? ''" />
    <x-form-field name="phone" label="Phone" :value="$hotel->phone ?? ''" />
    <x-form-field name="description" label="Description" type="textarea" :value="$hotel->description ?? ''" :required="true" />
</div>
