@extends('layouts.main')

@section('title', 'Chat - Morcs')

@section('content')
<div class="container py-4">
    <div class="row" style="min-height: 80vh;">
        <!-- User List -->
        <div class="col-lg-3 col-md-4 mb-4 mb-md-0">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-people-fill me-2"></i> Chat
                </div>
                <ul class="list-group list-group-flush">
                    @foreach($users as $u)
                        <a href="{{ route('chatadmin.index', $u->id) }}" class="list-group-item d-flex">
                            <img src="{{ $u->getProfileImageUrl() }}" alt="profile" class="rounded-circle me-2" width="40" height="40">
                            <div class="flex-fill">
                                <div class="d-flex justify-content-between">
                                    <span>{{ $u->name }}</span>
                                    @if(isset($unreadCounts[$u->id]))
                                        <span class="badge bg-danger">{{ $unreadCounts[$u->id] }}</span>
                                    @endif
                                </div>
                                <!-- <small class="text-muted">Online</small> -->
                            </div>
                        </a>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- Chat Area -->
        <div class="col-lg-9 col-md-8">
            @if($chatWith)
                <div class="card h-100 d-flex flex-column">
                    <div class="card-header bg-primary text-white d-flex align-items-center">
                        <img src="{{ $chatWith->getProfileImageUrl() }}" alt="profile" class="rounded-circle me-2" width="40" height="40">
                        <div>
                            <div class="fw-bold">{{ $chatWith->name }}</div>
                            <small>
                                <!-- <i class="bi bi-circle-fill text-success me-1" style="font-size: 8px;"></i>
                                Online -->
                            </small>
                        </div>
                    </div>
                    <div class="card-body overflow-auto" id="chat-messages" style="flex:1 1 auto; max-height: 60vh;">
                        @include('chatadmin.partials.messages', ['chats' => $chats, 'chatWith' => $chatWith])
                    </div>
                    <div class="card-footer">
                        <form id="chat-form" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="to_id" value="{{ $chatWith->id }}">
                            <div class="input-group">
                                <input type="text" name="message" class="form-control" placeholder="silahkan ketik pesan..." required>
                                <label class="btn btn-outline-secondary mb-0">
                                    <i class="bi bi-image"></i>
                                    <input type="file" name="files[]" accept="image/*" class="d-none file-input" multiple>
                                </label>
                                <label class="btn btn-outline-secondary mb-0">
                                    <i class="bi bi-paperclip"></i>
                                    <input type="file" name="files[]" class="d-none file-input" multiple>
                                </label>
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-send-fill"></i>
                                </button>
                            </div>
                            <div id="file-preview" class="mt-2 d-none">
                                <div class="d-flex flex-wrap gap-2" id="file-preview-content"></div>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-chat-dots display-3 text-primary mb-3"></i>
                        <h4 class="text-muted mb-3">Welcome to Simple Chat</h4>
                        <p class="text-muted">Select a user from the list to start chatting</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@if($chatWith)
    @section('scripts')
    <script>
        $(function() {
            // File preview
            $('.file-input').on('change', function () {
                const $preview = $('#file-preview');
                const $content = $('#file-preview-content');
                $content.empty();
                const files = this.files;
                if (files.length > 0) {
                    $preview.removeClass('d-none');
                    for (let i = 0; i < files.length; i++) {
                        const file = files[i];
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const ext = file.name.split('.').pop().toLowerCase();
                            const isImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(ext);
                            let preview = '';
                            if (isImage) {
                                preview = `<div class="position-relative">
                                    <img src="${e.target.result}" class="img-thumbnail rounded" style="max-height: 80px;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle" style="width: 20px; height: 20px; font-size: 10px;" onclick="$(this).parent().remove()">×</button>
                                </div>`;
                            } else {
                                preview = `<div class="border rounded p-2 bg-light position-relative">
                                    <i class="bi bi-paperclip me-1"></i>
                                    <small>${file.name}</small>
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 rounded-circle" style="width: 20px; height: 20px; font-size: 10px;" onclick="$(this).parent().remove()">×</button>
                                </div>`;
                            }
                            $content.append(preview);
                        };
                        reader.readAsDataURL(file);
                    }
                } else {
                    $preview.addClass('d-none');
                }
            });

            // Kirim chat
            $('#chat-form').on('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(this);
                const $btn = $(this).find('button[type=submit]');
                $btn.prop('disabled', true).html('<i class="bi bi-hourglass-split"></i>');
                $.ajax({
                    url: "{{ route('chatadmin.send') }}",
                    method: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (res) {
                        if (res.success) {
                            $('#chat-form')[0].reset();
                            $('#file-preview').addClass('d-none');
                            $('#file-preview-content').empty();
                            fetchMessages(true); // Scroll ke bawah setelah kirim pesan
                            location.reload();   // <--- Tambahkan ini
                        } else {
                            alert(res.message);
                        }
                    },
                    error: function (xhr) {
                        if (xhr.status === 422) {
                            const errors = xhr.responseJSON.errors;
                            alert(Object.values(errors).flat().join("\n"));
                        } else {
                            alert("Gagal mengirim pesan.");
                        }
                    },
                    complete: function() {
                        $btn.prop('disabled', false).html('<i class="bi bi-send-fill"></i>');
                    }
                });
            });


            // Fetch chat
            function fetchMessages(scrollToBottom = false) {
                $.get("{{ route('chatadmin.fetch', $chatWith->id) }}", function (html) {
                    $('#chat-messages').html(html);
                    if (scrollToBottom) {
                        $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);
                    }
                });
            }

            // Scroll ke bawah saat load pertama
            $('#chat-messages').scrollTop($('#chat-messages')[0].scrollHeight);

            // Auto refresh tiap 3 detik, tanpa scroll ke bawah
            setInterval(function() {
                fetchMessages(false);
            }, 3000);
        });
    </script>
    @endsection
@endif