@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">

            {{-- HEADER + TIMER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold">
                    Soal {{ $index + 1 }} / {{ count($questionIds) }}
                </h5>

                @if($attempt->quiz->time_limit)
                <div class="badge bg-danger fs-6" id="timer">
                    Loading...
                </div>
                @endif
            </div>

            {{-- PROGRESS BAR --}}
            <div class="progress mb-4" style="height: 8px;">
                <div class="progress-bar"
                    style="width: {{ (($index+1)/count($questionIds))*100 }}%">
                </div>
            </div>

            {{-- PERTANYAAN --}}
            <h5 class="fw-bold mb-4">{{ $question->question }}</h5>

            {{-- FORM --}}
            <form method="POST" action="{{ route('quiz.answer', [$attempt->id, $index]) }}" id="quizForm">
                @csrf

                {{-- hidden flag auto submit --}}
                <input type="hidden" name="auto_submit" value="1">

                {{-- OPTIONS --}}
                @foreach($question->options as $option)
                <div class="mb-3">
                    <label class="w-100 p-3 border rounded-3 option-box" style="cursor:pointer;">
                        <input type="radio"
                               name="option_id"
                               value="{{ $option->id }}"
                               class="me-2"
                               {{ optional($attempt->answers->where('question_id', $question->id)->first())->selected_option_id == $option->id ? 'checked' : '' }}>
                        {{ $option->option_text }}
                    </label>
                </div>
                @endforeach

                {{-- NAV BUTTON --}}
                <div class="d-flex justify-content-between mt-4">

                    {{-- PREV --}}
                    @if($index > 0)
                        <a href="{{ route('quiz.question', [$attempt->id, $index - 1]) }}"
                           class="btn btn-outline-secondary">
                            ← Sebelumnya
                        </a>
                    @else
                        <div></div>
                    @endif

                    {{-- NEXT / SUBMIT --}}
                    @if($index < count($questionIds) - 1)
                        <button type="submit"
                                class="btn btn-primary"
                                id="nextBtn">
                            Selanjutnya →
                        </button>
                    @else
                        <button type="submit"
                                formaction="{{ route('quiz.submit', $attempt->id) }}"
                                class="btn btn-success"
                                id="nextBtn">
                            Selesai
                        </button>
                    @endif

                </div>
            </form>

            {{-- NAVIGATOR --}}
            <hr>

            <div class="d-flex flex-wrap">
                @foreach($questionIds as $i => $qId)
                    @php
                        $answered = $attempt->answers->where('question_id', $qId)->count();
                    @endphp

                    <a href="{{ route('quiz.question', [$attempt->id, $i]) }}"
                       class="btn btn-sm me-2 mb-2 
                       {{ $answered ? 'btn-success' : 'btn-outline-secondary' }}">
                        {{ $i + 1 }}
                    </a>
                @endforeach
            </div>

        </div>
    </div>

</div>

{{-- ================== SCRIPT ================== --}}
<script>
document.addEventListener("DOMContentLoaded", function() {

    // ================= TIMER FIX =================
    @if($attempt->quiz->time_limit && $attempt->started_at)

        let startedAt = new Date("{{ $attempt->started_at }}").getTime();
        let now = new Date().getTime();

        let duration = {{ $attempt->quiz->time_limit * 60 }} - Math.floor((now - startedAt) / 1000);

        if (duration < 0) duration = 0;

        let timer = setInterval(function() {
            let minutes = Math.floor(duration / 60);
            let seconds = duration % 60;

            document.getElementById('timer').innerText =
                minutes + ":" + (seconds < 10 ? "0" : "") + seconds;

            if (duration <= 0) {
                clearInterval(timer);
                alert("Waktu habis!");

                // ✅ FIX: submit POST (bukan redirect GET)
                document.getElementById('quizForm').submit();
            }

            duration--;
        }, 1000);

    @endif


    // ================= VALIDASI WAJIB PILIH =================
    document.getElementById('quizForm').addEventListener('submit', function(e) {

        // kalau auto submit (timer habis), skip validasi
        let autoSubmit = document.querySelector('input[name="auto_submit"]').value;

        if (!autoSubmit) {
            let checked = document.querySelector('input[name="option_id"]:checked');

            if (!checked) {
                e.preventDefault();
                alert("Silakan pilih jawaban dulu!");
            }
        }
    });


    // ================= AUTO SAVE =================
    document.querySelectorAll('input[name="option_id"]').forEach(radio => {
        radio.addEventListener('change', function() {

            fetch("{{ route('quiz.answer', [$attempt->id, $index]) }}", {
                method: "POST",
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    option_id: this.value
                })
            });

            checkAnswer();
        });
    });


    // ================= DISABLE NEXT =================
    const nextBtn = document.getElementById('nextBtn');

    function checkAnswer() {
        let checked = document.querySelector('input[name="option_id"]:checked');
        nextBtn.disabled = !checked;
    }

    checkAnswer();

});
</script>

{{-- OPTIONAL STYLE --}}
<style>
.option-box:hover {
    background-color: #f8f9fa;
}
</style>

@endsection