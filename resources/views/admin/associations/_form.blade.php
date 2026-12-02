<div class="stack">
    <x-form-field
        name="name"
        label="Association Name"
        :value="$association->name ?? ''"
        :required="true"
        placeholder="e.g. Dhaka Students Association, SUST"
    />

    <x-form-field
        name="district"
        label="District"
        :value="$association->district ?? ''"
        placeholder="e.g. Dhaka"
    />

    <x-form-field
        name="description"
        label="Description &amp; Contacts"
        type="textarea"
        :value="$association->description ?? ''"
        :required="true"
        hint="Plain text or simple HTML tags (&lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, &lt;a&gt;) are supported."
    />
</div>
