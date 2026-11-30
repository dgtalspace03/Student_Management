
<select {{ $attributes->merge(['class' => 'form-control']) }}>
    <option value="">All</option>

    @foreach (all_categories() as $category)
        <option
          @selected($attributes->get('value') == $category->slug)
         value="{{ $category->id }}">{{ $category->name }}
        </option>
    @endforeach
</select>