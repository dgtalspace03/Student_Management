<div class="dropdown">
    <button  class="btn btn-light dropdown-toggle d-flex gap-2 align-items-center" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
      @php
        $render=config('constant.languages')[getLocale()];
      @endphp
        <span>{!! $render['flag'] !!}</span>
        <span>{{ $render['text'] }}</span>
    </button>
    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
        @foreach (config('constant.languages') as $code => $render)
            <li>
                <form action="{{ route('setLanguage', $code) }}" method="POST">
                    @csrf
                    <button type="submit" class="dropdown-item d-flex gap-2">
                        <span>{!! $render['flag'] !!}</span>
                        <span>{{ $render['text'] }}</span>
                    </button>
                </form>
            </li>
        @endforeach
    </ul>
</div>
