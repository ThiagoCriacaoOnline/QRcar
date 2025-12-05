    @php 
        $dados = empty($notificacoes) ? Auth::user()->unreadNotifications()->take(5)->get() : $notificacoes
    @endphp
    @foreach ($dados as $notification)
        <li class="d-flex align-items-start">
            <div class="activity-line"></div>
            <div class="activity-dot-primary"></div>
            <div class="flex-grow-1">
                <h6 class="f-w-600 font-primary"><span> @dataHoraBr($notification->created_at) </span>
                    <span class="circle-dot-primary float-end">
                        <i class="fa-solid {{ $notification->data['icon'] }}"></i>
                    </span>
                </h6>
                {{-- <h5>Alice Goodwin</h5> --}}
                <p class="mb-0">
                    @if (in_array($notification->data['service'], ['alteracao-cadastral', 'imposto-de-renda', 'demonstrativo-de-coparticipacao']))
                        <a href="/{{ $notification->data['service'] }}"
                            class="marcar-lida" data-notificacao="{{ $notification->id }}">
                    @elseif ($notification->data['service'] == 'procedimentos-fila')
                        <a href="/procedimentos/{{ $notification->data['id_solicitacao'] }}/detalhamento-fila"
                            class="marcar-lida" data-notificacao="{{ $notification->id }}">
                    @else
                        <a href="/{{ $notification->data['service'] }}/{{ $notification->data['id_solicitacao'] }}/detalhamento"
                                class="marcar-lida" data-notificacao="{{ $notification->id }}">
                    @endif
                    {{ $notification->data['message'] }} </a>
                </p>
            </div>
        </li>
    @endforeach
{{-- 
    <li class="d-flex align-items-start">
        <div class="activity-line"></div>
        <div class="activity-dot-primary"></div>
        <div class="flex-grow-1">
            <h6 class="f-w-600 font-primary">30-04-2024<span>Today</span><span
                    class="circle-dot-primary float-end">
                    <svg class="circle-color">
                        <use href="{{ asset('/assets/svg/iconly-sprite.svg#circle') }}"></use>
                    </svg></span></h6>
            <h5>Alice Goodwin</h5>
            <p class="mb-0">Fashion should be fun. It shouldn't be labelled intellectual.</p>
        </div>
    </li> --}}