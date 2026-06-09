<div><label class="text-sm font-medium">Nom</label><input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="input-premium" required><p x-show="error('name')" x-text="error('name')" class="mt-1 text-xs text-red-500"></p></div>
<div><label class="text-sm font-medium">Email</label><input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="input-premium" required><p x-show="error('email')" x-text="error('email')" class="mt-1 text-xs text-red-500"></p></div>
<div><label class="text-sm font-medium">Mot de passe</label><input type="password" name="password" class="input-premium" {{ isset($user) ? '' : 'required' }}><p x-show="error('password')" x-text="error('password')" class="mt-1 text-xs text-red-500"></p></div>
<div><label class="text-sm font-medium">Confirmation</label><input type="password" name="password_confirmation" class="input-premium"><p x-show="error('password_confirmation')" x-text="error('password_confirmation')" class="mt-1 text-xs text-red-500"></p></div>
<div>
    <label class="text-sm font-medium">Rôle</label>
    <select name="role" class="input-premium" required>
        @foreach($roles as $role)
            <option value="{{ $role->value }}" @selected(old('role', $user->role->value ?? '') === $role->value)>{{ ucfirst($role->value) }}</option>
        @endforeach
    </select>
    <p x-show="error('role')" x-text="error('role')" class="mt-1 text-xs text-red-500"></p>
</div>
<div><label class="text-sm font-medium">Téléphone</label><input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="input-premium"><p x-show="error('phone')" x-text="error('phone')" class="mt-1 text-xs text-red-500"></p></div>
<div><label class="text-sm font-medium">Matricule</label><input type="text" name="matricule" value="{{ old('matricule', $user->matricule ?? '') }}" class="input-premium"><p x-show="error('matricule')" x-text="error('matricule')" class="mt-1 text-xs text-red-500"></p></div>
<div><label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" data-default-checked="true" @checked(old('is_active', $user->is_active ?? true))> Actif</label><p x-show="error('is_active')" x-text="error('is_active')" class="mt-1 text-xs text-red-500"></p></div>
