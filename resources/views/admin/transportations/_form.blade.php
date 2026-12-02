<div class="stack">
    <x-form-field
        name="source"
        label="Starting Point (Source)"
        :value="$transportation->source ?? ''"
        :required="true"
        placeholder="e.g. Ambarkhana Point, Sylhet"
    />

    <x-form-field
        name="middle_point"
        label="Via / Intermediate Stops"
        :value="$transportation->middle_point ?? ''"
        placeholder="e.g. Pathantula -> Modina Market"
    />

    <x-form-field
        name="destination"
        label="Destination"
        :value="$transportation->destination ?? ''"
        :required="true"
        placeholder="e.g. SUST Main Gate, Kumargaon, Sylhet"
    />

    <x-form-field
        name="cost"
        label="Estimated Fare / Cost"
        :value="$transportation->cost ?? ''"
        placeholder="e.g. 15-20 BDT (Shared CNG)"
    />
</div>
