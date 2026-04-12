@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg rounded-5 overflow-hidden bg-white">
                
                {{-- Header & Progress --}}
                <div class="p-4 border-bottom bg-faint">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-dark rounded-pill px-3 py-2 fw-bold" style="font-size: 0.75rem;">
                            SOAL {{ $index + 1 }} DARI {{ count($questionIds) }}
                        </span>
                        
                        @if($attempt->quiz->time_limit)
                        <div class="d-flex align-items-center text-danger fw-black fs-5" id="timerContainer">
                            <i class="bi bi-stopwatch-fill me-2 pulse"></i>
                            <span id="timer">--:--</span>
                        </div>
                        @endif
                    </div>

                    <div class="progress rounded-pill shadow-inner" style="height: 10px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                             style="width: {{ (($index+1)/count($questionIds))*100 }}%"></div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">

                    {{-- Pertanyaan --}}
                    <h3 class="fw-bold text-dark mb-5 lh-base text-center">
                        {{ $question->question }}
                    </h3>

                    <form method="POST" action="{{ route('quiz.answer', [$attempt->id, $index]) }}" id="quizForm">
                        @csrf
                        <input type="hidden" name="auto_submit" value="1">
                        
                        <div class="row g-3">
                            @foreach($question->options as $key => $option)
                            <div class="col-12">
                                <label class="option-container w-100 p-4 border rounded-4 d-flex align-items-center shadow-sm" style="cursor:pointer;">
                                    
                                    <input type="radio" name="option_id" value="{{ $option->id }}" class="form-check-input me-3"
                                        {{ optional($attempt->answers->where('question_id', $question->id)->first())->selected_option_id == $option->id ? 'checked' : '' }}>
                                    
                                    <span class="option-label me-3 fw-bold text-muted">
                                        {{ chr(65 + $key) }}.
                                    </span>

                                    <span class="fw-medium text-dark">
                                        {{ $option->option_text }}
                                    </span>
                                </label>
                            </div>
                            @endforeach
                        </div>

                        <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                            
                            @if($index > 0)
                                <a href="{{ route('quiz.question', [$attempt->id, $index - 1]) }}" class="btn btn-light rounded-pill px-4 fw-bold border shadow-sm">
                                    <i class="bi bi-arrow-left me-2"></i> Sebelumnya
                                </a>
                            @else
                                <div></div>
                            @endif

                            @if($index < count($questionIds) - 1)
                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm" id="nextBtn">
                                    Lanjut <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            @else
                                <button type="submit"
                                        formaction="{{ route('quiz.submit', $attempt->id) }}"
                                        class="btn btn-success rounded-pill px-5 py-2 fw-bold shadow-sm"
                                        id="nextBtn">
                                    Selesaikan Kuis <i class="bi bi-check-all ms-1"></i>
                                </button>
                            @endif

                        </div>
                    </form>
                </div>
            </div>

            {{-- Navigator --}}
            <div class="mt-4 text-center">
                <p class="small text-muted fw-bold text-uppercase mb-3">Navigasi Soal</p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    @foreach($questionIds as $i => $qId)
                        @php $answered = $attempt->answers->where('question_id', $qId)->count(); @endphp
                        <a href="{{ route('quiz.question', [$attempt->id, $i]) }}" 
                           class="btn btn-sm rounded-circle 
                           {{ $index == $i ? 'btn-primary' : ($answered ? 'btn-success' : 'btn-white border') }}" 
                           style="width:35px;height:35px;">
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

    @if($attempt->quiz->time_limit && $attempt->started_at)

        let startedAt = new Date("{{ \Carbon\Carbon::parse($attempt->started_at)->format('Y-m-d H:i:s') }}").getTime();
        let limitMinutes = {{ $attempt->quiz->time_limit }};

        let duration = (limitMinutes * 60) - Math.floor((new Date().getTime() - startedAt) / 1000);

        if (duration < 0) duration = 0;

        let timerInterval = setInterval(function() {

            if (duration <= 0) {
                clearInterval(timerInterval);

                Swal.fire({
                    title: 'Waktu Habis!',
                    text: 'Kuis otomatis dikumpulkan.',
                    icon: 'warning',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {

                    let form = document.getElementById('quizForm');

                    // SET ACTION KE SUBMIT FINAL
                    form.action = "{{ route('quiz.submit', $attempt->id) }}";

                    form.submit();

                    setTimeout(() => {
                        window.location.href = "{{ route('quiz.submit', $attempt->id) }}";
                    }, 1500);
                });

            } else {
                let m = Math.floor(duration / 60);
                let s = duration % 60;

                document.getElementById('timer').innerText =
                    (m < 10 ? "0"+m : m) + ":" + (s < 10 ? "0"+s : s);

                if(duration < 60){
                    document.getElementById('timerContainer').classList.add('text-blink');
                }

                duration--;
            }

        }, 1000);

    @endif

    // AUTO SAVE
    document.querySelectorAll('input[name="option_id"]').forEach(radio => {
        radio.addEventListener('change', function() {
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
    nextBtn.disabled = !document.querySelector('input[name="option_id"]:checked');

});
</script>

<style>
.bg-faint { background:#fafbfc; }
.option-container { border:2px solid #f1f3f5 !important; }
.option-container:has(input:checked) { border-color:#0d6efd !important; background:#f0f7ff; }
.text-blink { animation: blink 1s infinite; }
@keyframes blink { 50% { opacity:0.3; } }
</style>

@endsection