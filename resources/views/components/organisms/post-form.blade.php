<form>
    @include('components.molecules.form-group', [
        'name' => 'title',
        'placeholder' => 'Title'
    ])

    @include('components.molecules.form-group', [
        'name' => 'content',
        'placeholder' => 'Content'
    ])

    @include('components.atoms.button', [
        'type' => 'submit'
    ])
        Save
    @endinclude
</form>
