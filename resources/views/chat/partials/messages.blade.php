<div>
    @foreach($chats as $chat)
        @php
            $isOwn = $chat->from_id == auth()->id();
            $user = $isOwn ? auth()->user() : $chatWith;
            $time = \Carbon\Carbon::parse($chat->created_at)->format('H:i');
        @endphp

        <div class="d-flex mb-3 {{ $isOwn ? 'justify-content-end' : 'justify-content-start' }}">
            @if(!$isOwn)
                <img src="{{ $user->getProfileImageUrl() }}" class="rounded-circle me-2 align-self-end" width="36" height="36" alt="profile">
            @endif

            <div class="d-flex flex-column" style="max-width: 75%;">
                <div class="p-3 {{ $isOwn ? 'bg-white border' : 'bg-light border' }} rounded-4 shadow-sm position-relative">
                    {{-- Pesan teks --}}
                    @if($chat->message)
                        <div class="mb-1" style="word-wrap: break-word;">{{ $chat->message }}</div>
                    @endif

                    {{-- Lampiran file --}}
                    @if($chat->files)
                        @foreach(json_decode($chat->files) as $file)
                            @php
                                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                $url = asset('storage/' . $file);
                            @endphp
                            <div class="mt-2">
                                @if(in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                    <a href="{{ $url }}" target="_blank">
                                        <img src="{{ $url }}" alt="image" class="img-fluid rounded" style="max-width: 150px;">
                                    </a>
                                @elseif($ext === 'pdf')
                                    <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-file-pdf"></i> View PDF
                                    </a>
                                @elseif(in_array($ext, ['mp3', 'wav', 'ogg']))
                                    <audio controls style="max-width: 200px;">
                                        <source src="{{ $url }}" type="audio/{{ $ext }}">
                                        Your browser does not support the audio element.
                                    </audio>
                                @elseif(in_array($ext, ['mp4', 'webm', 'ogg']))
                                    <video controls width="250" class="rounded">
                                        <source src="{{ $url }}" type="video/{{ $ext }}">
                                        Your browser does not support the video tag.
                                    </video>
                                @elseif(in_array($ext, ['sql', 'txt', 'json', 'js', 'php', 'py', 'html', 'css']))
                                    <pre class="bg-dark text-white p-2 rounded mt-2" style="font-size: 12px; max-height: 200px; overflow:auto;">
                                        {{ $chat->file_contents[$file] ?? 'File content not available.' }}
                                    </pre>
                                @else
                                    <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-file-earmark"></i> {{ basename($file) }}
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    @endif

                    {{-- Waktu dan centang --}}
                    <div class="text-muted text-end small mt-1">
                        @php
                            $time = \Carbon\Carbon::parse($chat->created_at)
                                ->setTimezone('Asia/Jakarta')
                                ->format('H:i');
                        @endphp
                        {{ $time }}

                        @if($isOwn)
                            @if($chat->is_read)
                                <i class="bi bi-check2-all ms-1 text-primary" title="Dibaca"></i>
                            @else
                                <i class="bi bi-check2 ms-1 text-muted" title="Terkirim, belum dibaca"></i>
                            @endif
                        @endif
                    </div>

                </div>
            </div>

            @if($isOwn)
                <img src="{{ $user->getProfileImageUrl() }}" class="rounded-circle ms-2 align-self-end" width="36" height="36" alt="profile">
            @endif
        </div>
    @endforeach
</div>
