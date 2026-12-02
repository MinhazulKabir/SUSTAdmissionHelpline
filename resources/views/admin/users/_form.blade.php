<div class="stack">
    <x-form-field name="name" label="Full Name" :value="$user->name ?? ''" :required="true" />
    <x-form-field name="email" label="Email Address" type="email" :value="$user->email ?? ''" :required="true" />
    <x-form-field
        name="password"
        label="Password"
        type="password"
        :required="! isset($user)"
        :hint="isset($user) ? 'Leave blank to keep the current password.' : 'Minimum 8 characters.'"
    />
    <x-form-field name="role_id" label="Role" type="select" :options="$roles" :value="$user->role_id ?? ''" :required="true" />
</div>
