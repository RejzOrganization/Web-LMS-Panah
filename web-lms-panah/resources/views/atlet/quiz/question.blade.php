@extends('layouts.app')

@section('content')
<div class="container py-3 py-md-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9 col-xl-8">
            <div class="card border-0 shadow-lg rounded-4 rounded-md-5 overflow-hidden bg-white">
                
                {{-- Header & Progress --}}
                <div class="p-3 p-md-4 border-bottom bg-faint">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mb-3">
                        <span class="badge bg-dark rounded-pill px-3 py-2 fw-bold" style="font-size: 0.7rem;">
                            SOAL {{ $index + 1 }} DARI {{ count($questionIds) }}
                        </span>
                        
                        @if($attempt->quiz->time_limit)
                        <div class="d-flex align-items-center text-danger fw-black fs-5" id="timerContainer">
                            <i class="bi bi-stopwatch-fill me-2 pulse"></i>
                            <span id="timer" class="font-monospace">--:--</span>
                        </div>
                        @endif
                    </div>

                    <div class="progress rounded-pill shadow-inner" style="height: 8px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                             style="width: {{ (($index+1)/count($questionIds))*100 }}%"></div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">

                    {{-- Pertanyaan --}}
                    <h3 class="fw-bold text-dark mb-4 mb-md-5 lh-base text-center fs-4 fs-md-3">
                        {{ $question->question }}
                    </h3>

                    <form method="POST" action="{{ route('quiz.answer', [$attempt->id, $index]) }}" id="quizForm">
                        @csrf
                        <input type="hidden" name="auto_submit" value="1">
                        
                        <div class="row g-3">
                            @foreach($question->options as $key => $option)
                            <div class="col-12">
                                <label class="option-container w-100 p-3 p-md-4 border rounded-4 d-flex align-items-center shadow-sm transition-all" style="cursor:pointer;">
                                    
                                    <input type="radio" name="option_id" value="{{ $option->id }}" class="form-check-input me-3 flex-shrink-0"
                                        {{ optional($attempt->answers->where('question_id', $question->id)->first())->selected_option_id == $option->id ? 'checked' : '' }}>
                                    
                                    <span class="option-label me-2 me-md-3 fw-bold text-muted flex-shrink-0">
                                        {{ chr(65 + $key) }}.
                                    </span>

                                    <span class="fw-medium text-dark small-md">
                                        {{ $option->option_text }}
                                    </span>
                                </label>
                            </div>
                            @endforeach
                        </div>

                        {{-- Navigasi Bawah --}}
                        <div class="d-flex justify-content-between align-items-center mt-5 pt-3 border-top gap-2">
                            
                            @if($index > 0)
                                <a href="{{ route('quiz.question', [$attempt->id, $index - 1]) }}" class="btn btn-light rounded-pill px-3 px-md-4 fw-bold border shadow-sm btn-sm-res">
                                    <i class="bi bi-arrow-left me-1"></i> <span class="d-none d-sm-inline">Sebelumnya</span>
                                </a>
                            @else
                                <div></div>
                            @endif

                            @if($index < count($questionIds) - 1)
                                <button type="submit" class="btn btn-primary rounded-pill px-4 px-md-5 py-2 fw-bold shadow-sm btn-sm-res" id="nextBtn">
                                    <span class="d-none d-sm-inline">Lanjut</span> <i class="bi bi-arrow-right ms-1"></i>
                                </button>
                            @else
                                <a href="{{ route('quiz.submit', $attempt->id) }}"
                                    class="btn btn-success rounded-pill px-4 px-md-5 py-2 fw-bold shadow-sm btn-sm-res">
                                    Selesai <i class="bi bi-check-all ms-1"></i>
                                </a>
                            @endif

                        </div>
                    </form>
                </div>
            </div>

            {{-- Grid Navigator (Responsive Flex) --}}
            <div class="mt-4 text-center">
                <p class="extra-small fw-bold text-muted text-uppercase mb-3 tracking-widest">Navigasi Soal</p>
                <div class="d-flex flex-wrap justify-content-center gap-2 px-2">
                    @foreach($questionIds as $i => $qId)
                        @php $answered = $attempt->answers->where('question_id', $qId)->count(); @endphp
                        <a href="{{ route('quiz.question', [$attempt->id, $i]) }}" 
                           class="btn btn-sm rounded-circle d-flex align-items-center justify-content-center transition-all
                           {{ $index == $i ? 'btn-primary shadow' : ($answered ? 'btn-success text-white' : 'btn-white border text-muted') }}" 
                           style="width:38px; height:38px; font-size: 0.85rem; font-weight: 700;">
                            {{ $i + 1 }}
                        </a>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {

    let isTimeUp = false;

    @if($attempt->quiz->time_limit && $attempt->started_at)
        let startedAt = new Date("{{ \Carbon\Carbon::parse($attempt->started_at)->format('Y-m-d H:i:s') }}").getTime();
        let limitMinutes = {{ $attempt->quiz->time_limit }};
        let duration = (limitMinutes * 60) - Math.floor((new Date().getTime() - startedAt) / 1000);

        if (duration < 0) duration = 0;

        let timerInterval = setInterval(function() {
            if (duration <= 0) {
                clearInterval(timerInterval);
                isTimeUp = true;

                Swal.fire({
                    title: 'Waktu Habis!',
                    text: 'Kuis otomatis dikumpulkan.',
                    icon: 'warning',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {

                    // 🔒 disable semua input
                    document.querySelectorAll("input, button").forEach(el => el.disabled = true);

                    // 🔥 REDIRECT (BUKAN POST)
                    window.location.href = "{{ route('quiz.submit', $attempt->id) }}";
                });
            } else {
                let m = Math.floor(duration / 60);
                let s = duration % 60;

                document.getElementById('timer').innerText =
                    (m < 10 ? "0"+m : m) + ":" + (s < 10 ? "0"+s : s);

                if(duration < 60)
                    document.getElementById('timerContainer').classList.add('text-blink');

                duration--;
            }
        }, 1000);
    @endif

    // 🔥 AUTO SAVE (ANTI TIME UP)
    document.querySelectorAll('input[name="option_id"]').forEach(radio => {
        radio.addEventListener('change', function() {

            if (isTimeUp) return;

            fetch("{{ route('quiz.answer', [$attempt->id, $index]) }}", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ option_id: this.value })
            });

            document.getElementById('nextBtn').disabled = false;
        });
    });

    const nextBtn = document.getElementById('nextBtn');
    if (nextBtn) {
        nextBtn.disabled = !document.querySelector('input[name="option_id"]:checked');
    }

});
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap');
    body { background-color: #f8fafc; font-family: 'Plus Jakarta Sans', sans-serif; }
    .bg-faint { background:#fafbfc; }
    .fw-black { font-weight: 800; }
    .extra-small { font-size: 0.65rem; }
    
    /* Option Container Styles */
    .option-container { 
        border: 2px solid #f1f3f5 !important; 
        transition: all 0.2s ease; 
    }
    .option-container:hover { border-color: #dee2e6 !important; background-color: #fafbfc; }
    .option-container:has(input:checked) { 
        border-color: #0d6efd !important; 
        background: #f0f7ff; 
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.1) !important;
    }
    
    .text-blink { animation: blink 1s infinite; }
    @keyframes blink { 50% { opacity:0.3; } }

    /* Button adjustments for small screens */
    @media (max-width: 576px) {
        .btn-sm-res { padding: 0.5rem 1rem !important; font-size: 0.85rem !important; }
        .card-body { padding: 1.5rem !important; }
    }

    .shadow-inner { box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); }
    .transition-all { transition: all 0.25s ease-in-out; }
</style>
@endsection