<x-input
    label="Name"
    name="name"
    :value="old('name')"
    required
    :error="$errors->first('name')"
/>

<x-input
    label="Email"
    name="email"
    type="email"
    :value="old('email')"
    required
    :error="$errors->first('email')"
/>

<x-input
    label="Company"
    name="company"
    :value="old('company')"
    :error="$errors->first('company')"
/>
