<div>
    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">Module</label>
    <select name="module_id" class="input-pro" required>
        @foreach($modules as $m)
            <option value="{{ $m->id }}" @selected(old('module_id', $entry->module_id ?? '') == $m->id)>{{ $m->name }}</option>
        @endforeach
    </select>
    <p x-show="error('module_id')" x-text="error('module_id')" class="mt-1 text-xs text-red-500"></p>
</div>
<div>
    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">Date</label>
    <input type="date" name="date" value="{{ old('date', isset($entry) ? $entry->date->format('Y-m-d') : date('Y-m-d')) }}" class="input-pro" required>
    <p x-show="error('date')" x-text="error('date')" class="mt-1 text-xs text-red-500"></p>
</div>
<div>
    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">Contenu du cours</label>
    <textarea name="contenu" class="input-pro resize-none" rows="4" required>{{ old('contenu', $entry->contenu ?? '') }}</textarea>
    <p x-show="error('contenu')" x-text="error('contenu')" class="mt-1 text-xs text-red-500"></p>
</div>
<div>
    <label class="text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5 block">Devoirs (optionnel)</label>
    <textarea name="devoirs" class="input-pro resize-none" rows="2">{{ old('devoirs', $entry->devoirs ?? '') }}</textarea>
    <p x-show="error('devoirs')" x-text="error('devoirs')" class="mt-1 text-xs text-red-500"></p>
</div>
