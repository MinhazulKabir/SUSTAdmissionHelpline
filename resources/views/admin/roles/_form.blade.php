<div class="stack">
    <x-form-field name="name" label="Role Name" :value="$role->name ?? ''" :required="true" />
    <x-form-field
        name="slug"
        label="Slug"
        :value="$role->slug ?? ''"
        :hint="isset($role) && $role->isSystem() ? 'System role slug cannot be changed.' : 'Optional URL-safe identifier (auto-generated if blank).'"
        :disabled="isset($role) && $role->isSystem()"
    />
</div>
