@props(['activity'])

<div class="card mb-4">
    <div class="flex-between">
        <h3 class="card-title">
            <a href="{{ route('activities.show', $activity) }}" style="color: inherit; text-decoration: none;">
                {{ $activity->title }}
            </a>
        </h3>
        <x-status-badge :activity="$activity" />
    </div>
    <p class="text-muted" style="font-size: 0.9rem; margin-bottom: 0.5rem;">
        📅 {{ $activity->date->format('d/m/Y') }} | 📍 {{ $activity->location ?? 'Sem local' }}
    </p>
    <p style="margin-bottom: 1rem;">{{ Str::limit($activity->description, 120) }}</p>

    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
        <span class="badge badge-{{ $activity->priority }}">Prioridade {{ $activity->prioridade_texto }}</span>
        @if($activity->category)
            <span class="badge" style="background: {{ $activity->category->color }}; color: #fff;">
                {{ $activity->category->name }}
            </span>
        @endif
        <span class="badge btn-secondary" style="border:none;">👤 {{ $activity->responsible ?? 'Sem responsável' }}</span>
    </div>

    <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 1rem 0;">

    <!-- Ações de Gestão (SÓ O PROFESSOR QUE CRIOU A ATIVIDADE VÊ) -->
    @can('update', $activity)
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap; margin-bottom: 1rem;">
            @if($activity->status === 'pendente')
                <form action="{{ route('activities.concluir', $activity) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-primary btn-small">✔ Concluir</button>
                </form>
            @else
                <form action="{{ route('activities.reabrir', $activity) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-secondary btn-small">↺ Reabrir</button>
                </form>
            @endif

            <a href="{{ route('activities.edit', $activity) }}" class="btn btn-secondary btn-small">✎ Editar</a>

            <form action="{{ route('activities.destroy', $activity) }}" method="POST" class="form-delete" style="display:inline;">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-small">🗑 Eliminar</button>
            </form>
        </div>
    @endcan

    <!-- INSCRIÇÃO DO UTILIZADOR (TODOS VEEM) -->
    <div style="border-top: 1px dashed var(--glass-border); padding-top: 1rem;">
        @if(auth()->user()->activities->contains($activity->id))
            <form action="{{ route('activities.unenroll', $activity) }}" method="POST" class="form-delete" data-confirm="Tens a certeza que queres cancelar a tua inscrição?">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-secondary btn-small" style="width: 100%; color: var(--msg-erro-txt); border-color: var(--msg-erro-txt);">
                    ✖ Cancelar Inscrição
                </button>
            </form>
        @else
            <form action="{{ route('activities.enroll', $activity) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-primary btn-small" style="width: 100%;">
                    🎟 Inscrever-me
                </button>
            </form>
        @endif
    </div>
</div>