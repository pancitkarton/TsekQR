<x-layouts.auth title="Create account | TsekQR">
    <div class="mb-4">
        <h2 class="mt-2 text-4xl font-semibold tracking-tight text-[#35101a]">Create your account</h2>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Sign up to get started.</p>
    </div>

    <div class="mb-6 grid grid-cols-2 rounded-xl border border-[#e8dfce] bg-white/70 p-1.5 text-sm">
        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2.5 text-center font-medium text-[#766a6d] transition hover:bg-[#f3ead3] hover:text-[#5b1725]">Sign in</a>
        <a href="{{ route('signup') }}" aria-current="page" class="rounded-lg bg-[var(--red)] px-4 py-2.5 text-center font-semibold text-white shadow-sm">Create account</a>
    </div>

    <div class="mb-6" aria-label="Registration progress">
        <ol class="grid grid-cols-3 gap-2 text-center text-xs font-medium sm:text-sm">
            <li data-progress-item="1" aria-current="step" class="flex flex-col items-center gap-2 text-[#800000]">
                <span data-progress-circle class="flex h-8 w-8 items-center justify-center rounded-full border border-[#800000] bg-[#800000] text-white">1</span>
                <span>Account</span>
            </li>
            <li data-progress-item="2" class="flex flex-col items-center gap-2 text-[#766a6d]">
                <span data-progress-circle class="flex h-8 w-8 items-center justify-center rounded-full border border-[#e4daca] bg-white text-[#766a6d]">2</span>
                <span>Vehicle</span>
            </li>
            <li data-progress-item="3" class="flex flex-col items-center gap-2 text-[#766a6d]">
                <span data-progress-circle class="flex h-8 w-8 items-center justify-center rounded-full border border-[#e4daca] bg-white text-[#766a6d]">3</span>
                <span>Review</span>
            </li>
        </ol>
        <p id="step-description" class="mt-3 text-center text-xs text-[#766a6d]">Step 1 of 3 · Account information</p>
    </div>

    <form id="registration-form" class="space-y-5" onsubmit="event.preventDefault();">
        <section data-step-panel="1" class="space-y-4">
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="first_name" class="mb-2 block text-sm font-medium text-[#3d3033]">First name</label>
                <input id="first_name" name="first_name" type="text" autocomplete="given-name" placeholder="First name" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
            </div>
            <div>
                <label for="last_name" class="mb-2 block text-sm font-medium text-[#3d3033]">Last name</label>
                <input id="last_name" name="last_name" type="text" autocomplete="family-name" placeholder="Last name" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
            </div>
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#3d3033]">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="example@gmail.com" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <div>
            <label for="affiliation" class="mb-2 block text-sm font-medium text-[#3d3033]">Which best describes your role at the university?</label>
            <select id="affiliation" name="affiliation" required onchange="toggleStudentNumber()" class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#5a4d50] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                <option value="" disabled selected>Select your affiliation</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="staff">Staff</option>
            </select>
        </div>

        <div id="student-number-section" hidden>
            <label for="student_number" class="mb-2 block text-sm font-medium text-[#3d3033]">Student number</label>
            <input id="student_number" name="student_number" type="text" autocomplete="off" placeholder="Enter your student number" disabled class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-[#3d3033]">Password</label>
            <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Create a password" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <label class="flex cursor-pointer items-start gap-2.5 pt-1 text-xs leading-5 text-[#766a6d]">
            <input type="checkbox" required class="mt-0.5 h-4 w-4 rounded border-[#cfc3ae] accent-[#5b1725]">
            <span>I confirm that the information I provide is accurate and belongs to me.</span>
        </label>

        <button type="submit" class="group flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl bg-[var(--red)] px-4 py-3.5 text-sm font-semibold text-white shadow-lg shadow-[#5b1725]/15 transition duration-200 hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
            Create account
            <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span>
        </button>
    </form>

    <script>
        function toggleStudentNumber() {
            const isStudent = document.getElementById('affiliation').value === 'student';
            const studentNumberSection = document.getElementById('student-number-section');
            const studentNumberInput = document.getElementById('student_number');

            studentNumberSection.hidden = !isStudent;
            studentNumberInput.disabled = !isStudent;
            studentNumberInput.required = isStudent;
        }
    </script>

    <dialog id="approval-modal" aria-labelledby="approval-modal-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#e8dfce] bg-white p-0 text-[#241a1d] shadow-2xl backdrop:bg-[#241a1d]/60">
        <div class="p-6 sm:p-8">
            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f3ead3] text-[#8b6b22]">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                </svg>
            </div>
            <p class="text-xs font-semibold tracking-[.16em] text-[#8b6b22]">ACCOUNT REVIEW</p>
            <h2 id="approval-modal-title" class="mt-2 text-2xl font-semibold tracking-tight text-[#35101a]">Your account needs approval</h2>
            <p class="mt-3 text-sm leading-6 text-[#766a6d]">An administrator must approve your application first. An activation link will be sent to your email once approved.</p>
            <button type="button" onclick="document.getElementById('approval-modal').close()" class="mt-6 cursor-pointer w-full rounded-xl bg-[#5b1725] px-4 py-3 text-sm font-semibold text-white transition hover:bg-[#45111d] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Got it</button>
        </div>
    </dialog>

    <p class="mt-6 text-center text-sm text-[#766a6d]">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-[#6b1e2d] underline decoration-[#d9b451] decoration-2 underline-offset-4 transition hover:text-[#8b6b22]">Sign in</a></p>
</x-layouts.auth>
