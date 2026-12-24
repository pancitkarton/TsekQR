<x-layouts.auth title="Create account | TsekQR">
    <div class="mb-4">
        <h2 class="mt-2 text-4xl font-semibold tracking-tight text-[#35101a]">Create your account</h2>
        <p class="mt-2 text-sm leading-6 text-[#766a6d]">Sign up to get started.</p>
    </div>

    <div class="mb-6 grid grid-cols-2 rounded-xl border border-[#e8dfce] bg-white/70 p-1.5 text-sm">
        <a href="{{ route('login') }}" class="rounded-lg px-4 py-2.5 text-center font-medium text-[#766a6d] decoration-2 underline-offset-4 transition hover:bg-[#f3ead3] hover:text-[#5b1725]">Sign in</a>
        <a href="{{ route('signup') }}" aria-current="page" class="rounded-lg bg-[var(--red)] px-4 py-2.5 text-center font-semibold text-white decoration-2 underline-offset-4 shadow-sm">Create account</a>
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
        <p id="step-description" class="mt-3 text-center text-xs text-[#766a6d]">Step 1 of 3 · Account Information</p>
    </div>

    <form id="registration-form" class="space-y-5" method="POST" action="{{ route('signup.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
        <section data-step-panel="1" class="space-y-4">
        <div id="account-validation-summary" role="status" aria-live="polite" hidden class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-4 py-3 text-sm text-[#5b1725]">
            <p class="font-semibold">Please complete or fix these items to continue:</p>
            <ul class="mt-2 list-inside list-disc space-y-1"></ul>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="first_name" class="mb-2 block text-sm font-medium text-[#3d3033]">First name</label>
                <input id="first_name" name="first_name" type="text" autocomplete="given-name" placeholder="First name" maxlength="100" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
            </div>
            <div>
                <label for="last_name" class="mb-2 block text-sm font-medium text-[#3d3033]">Last name</label>
                <input id="last_name" name="last_name" type="text" autocomplete="family-name" placeholder="Last name" maxlength="100" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
            </div>
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-[#3d3033]">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" placeholder="example@gmail.com" maxlength="255" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <div>
            <label for="affiliation" class="mb-2 block text-sm font-medium text-[#3d3033] cursor-pointer">Which best describes your role at the university?</label>
                <select id="affiliation" name="affiliation" required onchange="toggleStudentNumber(); toggleFacultyStaffId()" class="w-full rounded-xl cursor-pointer border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#5a4d50] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                <option value="" disabled selected>Select your affiliation</option>
                <option value="student" class="cursor-pointer">Student</option>
                <option value="faculty" class="cursor-pointer">Faculty</option>
                <option value="staff" class="cursor-pointer">Staff</option>
            </select>
        </div>

                <div id="student-number-section" hidden>
                    <label for="student_number" class="mb-2 block text-sm font-medium text-[#3d3033]">Student ID number</label>
                    <input id="student_number" name="student_number" type="text" autocomplete="off" placeholder="Enter your student number" maxlength="50" disabled class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                </div>
                <div id="faculty-staff-id-section" hidden>
                    <label id="faculty-staff-id-label" for="faculty_staff_id" class="mb-2 block text-sm font-medium text-[#3d3033]">University ID number</label>
                    <input id="faculty_staff_id" name="faculty_staff_id" type="text" autocomplete="off" placeholder="Enter your university ID number" maxlength="50" disabled class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
        </div>

        <div>
            <label for="password" class="mb-2 block text-sm font-medium text-[#3d3033]">Password</label>
            <div class="relative">
                <input id="password" name="password" type="password" autocomplete="new-password" placeholder="Create a password (at least 8 characters)" minlength="8" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 pr-12 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    <button type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex w-11 cursor-pointer items-center justify-center rounded-r-xl text-[#766a6d] transition-colors hover:bg-[#fbf8f1] hover:text-[#5b1725] focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#d9b451] active:scale-95" aria-controls="password">
                        <svg data-eye-open aria-hidden="true" class="absolute h-5 w-5 origin-center scale-100 opacity-100 transition duration-200 ease-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" /><circle cx="12" cy="12" r="3" /></svg>
                        <svg data-eye-closed aria-hidden="true" class="absolute h-5 w-5 origin-center scale-75 -rotate-12 opacity-0 transition duration-200 ease-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.25 0 9.75 7 9.75 7a16 16 0 0 1-3.2 4.1M6.2 6.2C3.7 7.8 2.25 12 2.25 12s3.5 7 9.75 7a10.7 10.7 0 0 0 4.1-.8" /></svg>
                </button>
            </div>
        </div>

        <div>
            <label for="confirmpassword" class="mb-2 block text-sm font-medium text-[#3d3033]">Confirm password</label>
            <div class="relative">
                <input id="confirmpassword" name="password_confirmation" type="password" autocomplete="new-password" placeholder="Confirm password" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 pr-12 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    <button type="button" onclick="togglePasswordVisibility('confirmpassword', this)" aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 flex w-11 cursor-pointer items-center justify-center rounded-r-xl text-[#766a6d] transition-colors hover:bg-[#fbf8f1] hover:text-[#5b1725] focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#d9b451] active:scale-95" aria-controls="confirmpassword">
                        <svg data-eye-open aria-hidden="true" class="absolute h-5 w-5 origin-center scale-100 opacity-100 transition duration-200 ease-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z" /><circle cx="12" cy="12" r="3" /></svg>
                        <svg data-eye-closed aria-hidden="true" class="absolute h-5 w-5 origin-center scale-75 -rotate-12 opacity-0 transition duration-200 ease-out motion-reduce:transition-none" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="m3 3 18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.25 0 9.75 7 9.75 7a16 16 0 0 1-3.2 4.1M6.2 6.2C3.7 7.8 2.25 12 2.25 12s3.5 7 9.75 7a10.7 10.7 0 0 0 4.1-.8" /></svg>
                </button>
            </div>
        </div>

        <label class="flex cursor-pointer items-start gap-2.5 pt-1 text-xs leading-5 text-[#766a6d]">
            <input type="checkbox" required class="mt-0.5 h-4 w-4 rounded border-[#cfc3ae] accent-[#5b1725]">
            <span>I confirm that the information I provide is accurate and belongs to me.</span>
        </label>

        <button id="continue-to-vehicle" type="button" onclick="goToStep(2)" class="group w-full cursor-pointer rounded-xl bg-[var(--red)] px-4 py-3.5 text-sm font-semibold text-white shadow-lg transition duration-200 ease-out hover:-translate-y-0.5 hover:brightness-90 hover:shadow-xl active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
            Continue to vehicle registration
            <span aria-hidden="true" class="inline-block transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
        </button>
        </section>

        <section data-step-panel="2" class="space-y-4" hidden>
            <div id="vehicle-validation-summary" role="status" aria-live="polite" hidden class="rounded-xl border border-[#e7d7ad] bg-[#fff9e8] px-4 py-3 text-sm text-[#5b1725]">
                <p class="font-semibold">Please complete or fix these items to continue:</p>
                <ul class="mt-2 list-inside list-disc space-y-1"></ul>
            </div>
            <div>
                <h3 id="vehicle-step-heading" tabindex="-1" class="text-xl font-semibold text-[#35101a]">Vehicle Registration</h3>
                <p class="mt-1 text-sm leading-6 text-[#766a6d]">Add your vehicle details and the documents needed for review.</p>
            </div>

            <fieldset id="vehicle-fields" class="m-0 min-w-0 space-y-4 border-0 p-0">
                <legend class="sr-only">Vehicle information and required documents</legend>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="plate_number" class="mb-2 block text-sm font-medium text-[#3d3033]">Plate number</label>
                        <input id="plate_number" name="plate_number" type="text" placeholder="e.g. ABC-1234" maxlength="20" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm uppercase outline-none transition placeholder:normal-case placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    </div>
                    <div>
                        <label for="vehicle_type" class="mb-2 block text-sm font-medium text-[#3d3033]">Vehicle type</label>
                        <select id="vehicle_type" name="vehicle_type" required onchange="toggleVehicleTypeOther()" class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm text-[#5a4d50] outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                            <option value="" disabled selected>Select type</option>
                            <option>Motorcycle</option>
                            <option>Car</option>
                            <option>SUV</option>
                            <option>Van</option>
                            <option>Pickup</option>
                            <option>Other</option>
                        </select>
                        <input id="vehicle_type_other" name="vehicle_type_other" type="text" placeholder="Type the vehicle type" maxlength="50" disabled hidden class="mt-2 w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    </div>
                    <div>
                        <label for="vehicle_make" class="mb-2 block text-sm font-medium text-[#3d3033]">Make</label>
                        <input id="vehicle_make" name="vehicle_make" type="text" placeholder="e.g. Toyota" maxlength="50" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    </div>
                    <div>
                        <label for="vehicle_model" class="mb-2 block text-sm font-medium text-[#3d3033]">Model</label>
                        <input id="vehicle_model" name="vehicle_model" type="text" placeholder="e.g. Vios" maxlength="50" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                    </div>
                        <div>
                            <label for="vehicle_color" class="mb-2 block text-sm font-medium text-[#3d3033]">Color</label>
                            <input id="vehicle_color" name="vehicle_color" type="text" placeholder="e.g. Pearl white" maxlength="50" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition placeholder:text-[#aa9fa1] hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                        </div>
                        <div>
                            <label for="or_expiry_date" class="mb-2 block text-sm font-medium text-[#3d3033]">OR/CR expiration date</label>
                            <input id="or_expiry_date" name="or_expiry_date" type="date" min="{{ now()->addDay()->toDateString() }}" required class="w-full rounded-xl border border-[#e4daca] bg-white px-4 py-3 text-sm outline-none transition hover:border-[#c8b47a] focus:border-[#8b6b22] focus:ring-4 focus:ring-[#d9b451]/15">
                            <p class="mt-1 text-xs text-[#766a6d]">Enter the date printed on your OR/CR. An administrator will verify it against your uploaded document.</p>
                        </div>
                </div>

                <div class="border-t border-[#e8dfce] pt-4">
                    <h4 class="font-semibold text-[#35101a]">Required documents</h4>
                    <p class="mt-1 text-xs leading-5 text-[#766a6d]">Choose a clear image or PDF. Files are only previewed here; they are not uploaded or saved.</p>
                </div>

                <div class="space-y-3">
                    <div class="rounded-xl border border-[#e8dfce] bg-white p-4">
                        <label for="document-or-cr" class="block text-sm font-semibold text-[#3d3033]">OR/CR photocopy</label>
                        <p class="mt-1 text-xs leading-5 text-[#766a6d]">Upload a clear copy of the vehicle’s Official Receipt and Certificate of Registration.</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <input id="document-or-cr" name="documents[or_cr]" type="file" accept=".pdf,image/*" required class="sr-only" data-document-input="or_cr" onchange="updateDocumentName('or_cr')">
                            <label id="document-button-or-cr" for="document-or-cr" class="cursor-pointer rounded-lg border border-[#d9b451] px-3 py-2 text-xs font-semibold text-[#5b1725] transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0 active:scale-[.98]">Choose file</label>
                            <span id="document-name-or-cr" class="text-xs text-[#766a6d]" aria-live="polite">No file selected</span>
                            <button type="button" data-remove-document="or_cr" onclick="removeDocument('or_cr')" hidden class="text-xs font-semibold text-[#800000] underline underline-offset-2 transition duration-150 hover:-translate-y-0.5 hover:text-[#5b1725] active:scale-[.98]">Remove</button>
                        </div>
                    </div>

                    <div class="rounded-xl border border-[#e8dfce] bg-white p-4">
                        <label for="document-university-id" class="block text-sm font-semibold text-[#3d3033]">Valid university ID</label>
                        <p class="mt-1 text-xs leading-5 text-[#766a6d]">Upload a clear copy. The name should match the registered vehicle owner.</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <input id="document-university-id" name="documents[university_id]" type="file" accept=".pdf,image/*" required class="sr-only" data-document-input="university_id" onchange="updateDocumentName('university_id')">
                            <label id="document-button-university-id" for="document-university-id" class="cursor-pointer rounded-lg border border-[#d9b451] px-3 py-2 text-xs font-semibold text-[#5b1725] transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0 active:scale-[.98]">Choose file</label>
                            <span id="document-name-university-id" class="text-xs text-[#766a6d]" aria-live="polite">No file selected</span>
                            <button type="button" data-remove-document="university_id" onclick="removeDocument('university_id')" hidden class="text-xs font-semibold text-[#800000] underline underline-offset-2 transition duration-150 hover:-translate-y-0.5 hover:text-[#5b1725] active:scale-[.98]">Remove</button>
                        </div>
                    </div>

                    <div id="student-document-card" class="rounded-xl border border-[#e8dfce] bg-white p-4" hidden>
                        <label for="document-student-id" class="block text-sm font-semibold text-[#3d3033]">Student ID or proof of student number</label>
                        <p class="mt-1 text-xs leading-5 text-[#766a6d]">Upload a clear student ID or other document confirming your student number.</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <input id="document-student-id" name="documents[student_id]" type="file" accept=".pdf,image/*" disabled class="sr-only" data-document-input="student_id" onchange="updateDocumentName('student_id')">
                            <label id="document-button-student-id" for="document-student-id" class="cursor-pointer rounded-lg border border-[#d9b451] px-3 py-2 text-xs font-semibold text-[#5b1725] transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0 active:scale-[.98]">Choose file</label>
                            <span id="document-name-student-id" class="text-xs text-[#766a6d]" aria-live="polite">No file selected</span>
                            <button type="button" data-remove-document="student_id" onclick="removeDocument('student_id')" hidden class="text-xs font-semibold text-[#800000] underline underline-offset-2 transition duration-150 hover:-translate-y-0.5 hover:text-[#5b1725] active:scale-[.98]">Remove</button>
                        </div>
                    </div>

                    <div class="rounded-xl border border-[#e8dfce] bg-white p-4">
                        <label for="document-photo" class="block text-sm font-semibold text-[#3d3033]">2×2 identification photo</label>
                        <p class="mt-1 text-xs leading-5 text-[#766a6d]">Upload a recent, clear 2×2 photo of the registered owner.</p>
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <input id="document-photo" name="documents[photo]" type="file" accept="image/*" required class="sr-only" data-document-input="photo" onchange="updateDocumentName('photo')">
                            <label id="document-button-photo" for="document-photo" class="cursor-pointer rounded-lg border border-[#d9b451] px-3 py-2 text-xs font-semibold text-[#5b1725] transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0 active:scale-[.98]">Choose file</label>
                            <span id="document-name-photo" class="text-xs text-[#766a6d]" aria-live="polite">No file selected</span>
                            <button type="button" data-remove-document="photo" onclick="removeDocument('photo')" hidden class="text-xs font-semibold text-[#800000] underline underline-offset-2 transition duration-150 hover:-translate-y-0.5 hover:text-[#5b1725] active:scale-[.98]">Remove</button>
                        </div>
                    </div>
                </div>
            </fieldset>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="goToStep(1)" class="w-1/3 cursor-pointer rounded-xl border border-[#d9b451] px-4 py-3 text-sm font-semibold text-[#5b1725] transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0 active:scale-[.98]">Back</button>
                <button id="continue-to-review" type="button" onclick="goToReview()" class="group flex-1 cursor-pointer rounded-xl bg-[var(--red)] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 ease-out hover:-translate-y-0.5 hover:brightness-90 hover:shadow-lg active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">
                    Continue to review
                    <span aria-hidden="true" class="inline-block transition-transform duration-200 group-hover:translate-x-1">&rarr;</span>
                </button>
            </div>
        </section>

        <section data-step-panel="3" class="space-y-4" hidden>
            <div>
                <h3 id="review-step-heading" tabindex="-1" class="text-xl font-semibold text-[#35101a]">Review your application</h3>
                <p class="mt-1 text-sm leading-6 text-[#766a6d]">Check your details before submitting for account review.</p>
            </div>

            <div class="rounded-xl border border-[#e8dfce] bg-white p-4">
                <div class="flex items-center justify-between gap-3">
                    <h4 class="font-semibold text-[#35101a]">Account information</h4>
                    <button type="button" onclick="goToStep(1)" class="text-xs font-semibold text-[#800000] underline underline-offset-2 transition duration-150 hover:-translate-y-0.5 hover:text-[#5b1725] active:scale-[.98] cursor-pointer">Edit</button>
                </div>
                <dl class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-[#766a6d]">Name</dt><dd id="review-name" class="break-words font-medium text-[#3d3033]">—</dd></div>
                    <div><dt class="text-xs text-[#766a6d]">Email</dt><dd id="review-email" class="break-words font-medium text-[#3d3033]">—</dd></div>
                    <div><dt class="text-xs text-[#766a6d]">Affiliation</dt><dd id="review-affiliation" class="font-medium text-[#3d3033]">—</dd></div>
                <div id="review-student-number-row" hidden><dt class="text-xs text-[#766a6d]">Student number</dt><dd id="review-student-number" class="font-medium text-[#3d3033]">—</dd></div>
                <div id="review-faculty-staff-id-row" hidden><dt id="review-faculty-staff-id-label" class="text-xs text-[#766a6d]">University ID number</dt><dd id="review-faculty-staff-id" class="font-medium text-[#3d3033]">—</dd></div>
                </dl>
            </div>

            <div class="rounded-xl border border-[#e8dfce] bg-white p-4">
                <div class="flex items-center justify-between gap-3">
                    <h4 class="font-semibold text-[#35101a]">Vehicle and documents</h4>
                    <button type="button" onclick="goToStep(2)" class="text-xs font-semibold text-[#800000] underline underline-offset-2 transition duration-150 hover:-translate-y-0.5 hover:text-[#5b1725] active:scale-[.98] cursor-pointer">Edit</button>
                </div>
                <dl id="review-vehicle-details" class="mt-3 grid gap-2 text-sm sm:grid-cols-2">
                    <div><dt class="text-xs text-[#766a6d]">Plate number</dt><dd id="review-plate" class="font-medium text-[#3d3033]">—</dd></div>
                    <div><dt class="text-xs text-[#766a6d]">Vehicle type</dt><dd id="review-type" class="font-medium text-[#3d3033]">—</dd></div>
                    <div><dt class="text-xs text-[#766a6d]">Make and model</dt><dd id="review-make-model" class="font-medium text-[#3d3033]">—</dd></div>
                    <div><dt class="text-xs text-[#766a6d]">Color</dt><dd id="review-color" class="font-medium text-[#3d3033]">—</dd></div>
                        <div><dt class="text-xs text-[#766a6d]">OR/CR expiration date</dt><dd id="review-or-expiry" class="font-medium text-[#3d3033]">—</dd></div>
                </dl>
                <div id="review-documents-section" class="mt-4 border-t border-[#eee7da] pt-3">
                    <p class="text-xs font-semibold text-[#3d3033]">Selected documents</p>
                    <ul id="review-documents" class="mt-2 space-y-1 text-xs text-[#766a6d]"></ul>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="goToStep(2)" class="w-1/3 rounded-xl border border-[#d9b451] px-4 py-3 text-sm font-semibold text-[#5b1725] transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#fff9e8] hover:shadow-sm active:translate-y-0 active:scale-[.98] cursor-pointer">Back</button>
                <button type="submit" class="flex-1 cursor-pointer rounded-xl bg-[var(--red)] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 ease-out hover:-translate-y-0.5 hover:brightness-90 hover:shadow-lg active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Submit application</button>
            </div>
        </section>
    </form>

    <script>
        function togglePasswordVisibility(inputId, button) {
            const input = document.getElementById(inputId);
            const showPassword = input.type === 'password';

            input.type = showPassword ? 'text' : 'password';
            button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
            button.setAttribute('aria-pressed', String(showPassword));
            button.querySelector('[data-eye-open]').hidden = showPassword;
            button.querySelector('[data-eye-closed]').hidden = !showPassword;
        }

        function toggleVehicleTypeOther() {
            const vehicleType = document.getElementById('vehicle_type');
            const customType = document.getElementById('vehicle_type_other');
            const isOther = vehicleType.value === 'Other';

            customType.hidden = !isOther;
            customType.disabled = !isOther;
            customType.required = isOther;

            updateContinueButtons();
        }

        function toggleStudentNumber() {
            const isStudent = document.getElementById('affiliation').value === 'student';
            const studentNumberSection = document.getElementById('student-number-section');
            const studentNumberInput = document.getElementById('student_number');
            const studentDocumentCard = document.getElementById('student-document-card');
            const studentDocumentInput = document.getElementById('document-student-id');

            studentNumberSection.hidden = !isStudent;
            studentNumberInput.disabled = !isStudent;
            studentNumberInput.required = isStudent;
            studentDocumentCard.hidden = !isStudent;
            studentDocumentInput.disabled = !isStudent;
            studentDocumentInput.required = isStudent;
            updateContinueButtons();
        }

        function updatePasswordConfirmationValidity() {
            const password = document.getElementById('password');
            const confirmation = document.getElementById('confirmpassword');

            confirmation.setCustomValidity(
                confirmation.value && confirmation.value !== password.value
                    ? 'The passwords do not match.'
                    : ''
            );
        }

        function updateFileValidity() {
            const maxFileSize = 5 * 1024 * 1024;
            const fileTypes = {
                or_cr: ['pdf', 'jpg', 'jpeg', 'png'],
                university_id: ['pdf', 'jpg', 'jpeg', 'png'],
                student_id: ['pdf', 'jpg', 'jpeg', 'png'],
                photo: ['jpg', 'jpeg', 'png'],
            };

            Object.entries(fileTypes).forEach(([key, allowedExtensions]) => {
                const input = document.querySelector(`[data-document-input="${key}"]`);
                const file = input.files[0];

                if (!file) {
                    input.setCustomValidity('');
                    return;
                }

                const extension = file.name.split('.').pop().toLowerCase();

                if (!allowedExtensions.includes(extension)) {
                    input.setCustomValidity('Choose a supported file type.');
                } else if (file.size > maxFileSize) {
                    input.setCustomValidity('Each file must be 5 MB or smaller.');
                } else {
                    input.setCustomValidity('');
                }
            });
        }

        let accountContinueAttempted = false;
        let vehicleContinueAttempted = false;

        function panelIsValid(panel) {
            return [...panel.querySelectorAll('input, select, textarea')]
                .filter((field) => !field.disabled)
                .every((field) => field.validity.valid);
        }

        function fieldLabel(field) {
            const label = [...document.querySelectorAll('#registration-form label[for]')]
                .find((candidate) => candidate.htmlFor === field.id)
                ?? field.closest('label');

            return label?.textContent.replace(/\s+/g, ' ').trim() || 'This field';
        }

        function validationMessage(field) {
            if (field.validity.customError) return field.validationMessage;
            if (field.validity.valueMissing) {
                return field.type === 'checkbox'
                    ? 'Confirm that the information is accurate to continue.'
                    : `${fieldLabel(field)} is required.`;
            }
            if (field.validity.typeMismatch && field.type === 'email') return 'Enter a valid email address.';
            if (field.validity.tooShort) return `${fieldLabel(field)} must be at least ${field.minLength} characters long.`;
            if (field.validity.tooLong) return `${fieldLabel(field)} must be no more than ${field.maxLength} characters long.`;

            return `${fieldLabel(field)} is invalid.`;
        }

        function updateValidationSummary(panel, summaryId, hasAttemptedContinue) {
            const summary = document.getElementById(summaryId);
            const list = summary.querySelector('ul');
            const invalidFields = [...panel.querySelectorAll('input, select, textarea')]
                .filter((field) => !field.disabled && !field.validity.valid);

            list.replaceChildren();
            invalidFields.forEach((field) => {
                const item = document.createElement('li');
                item.textContent = validationMessage(field);
                list.append(item);
            });
            summary.hidden = !hasAttemptedContinue || invalidFields.length === 0;
        }

        function updateContinueButtons() {
            const accountPanel = document.querySelector('[data-step-panel="1"]');
            const vehiclePanel = document.querySelector('[data-step-panel="2"]');

            if (!accountPanel || !vehiclePanel) return;

            updatePasswordConfirmationValidity();
            updateFileValidity();

            updateValidationSummary(accountPanel, 'account-validation-summary', accountContinueAttempted);
            updateValidationSummary(vehiclePanel, 'vehicle-validation-summary', vehicleContinueAttempted);
        }

        function validatePanel(panel) {
            updatePasswordConfirmationValidity();
            updateFileValidity();

            const fields = panel.querySelectorAll('input, select, textarea');

            for (const field of fields) {
                if (!field.matches(':disabled') && !field.checkValidity()) {
                    field.focus();
                    return false;
                }
            }

            return true;
        }

        function goToStep(step) {
            const targetPanel = document.querySelector(`[data-step-panel="${step}"]`);

            if (step === 2) {
                accountContinueAttempted = true;
                updateContinueButtons();

                if (!validatePanel(document.querySelector('[data-step-panel="1"]'))) {
                    return;
                }
            }

            document.querySelectorAll('[data-step-panel]').forEach((panel) => {
                panel.hidden = panel !== targetPanel;
            });

            document.querySelectorAll('[data-progress-item]').forEach((item) => {
                const itemStep = Number(item.dataset.progressItem);
                const circle = item.querySelector('[data-progress-circle]');
                const isCurrent = itemStep === step;
                const isComplete = itemStep < step;

                item.setAttribute('aria-current', isCurrent ? 'step' : 'false');
                item.classList.toggle('text-[#800000]', isCurrent);
                item.classList.toggle('text-[#766a6d]', !isCurrent);
                circle.classList.remove('bg-[#800000]', 'text-white', 'border-[#800000]', 'bg-[#f3ead3]', 'text-[#5b1725]', 'border-[#d9b451]', 'bg-white', 'text-[#766a6d]', 'border-[#e4daca]');

                if (isCurrent) {
                    circle.classList.add('bg-[#800000]', 'text-white', 'border-[#800000]');
                } else if (isComplete) {
                    circle.classList.add('bg-[#f3ead3]', 'text-[#5b1725]', 'border-[#d9b451]');
                } else {
                    circle.classList.add('bg-white', 'text-[#766a6d]', 'border-[#e4daca]');
                }
            });

            const stepNames = { 1: 'Account information', 2: 'Vehicle registration', 3: 'Review application' };
            document.getElementById('step-description').textContent = `Step ${step} of 3 · ${stepNames[step]}`;
            targetPanel.querySelector('h2, h3')?.focus({ preventScroll: true });
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function updateDocumentName(documentKey) {
            const input = document.querySelector(`[data-document-input="${documentKey}"]`);
            const fileName = document.getElementById(`document-name-${documentKey.replace('_', '-')}`);
            const removeButton = document.querySelector(`[data-remove-document="${documentKey}"]`);
            const replaceLabel = document.getElementById(`document-button-${documentKey.replace('_', '-')}`);

            fileName.textContent = input.files[0]?.name ?? 'No file selected';
            removeButton.hidden = !input.files.length;
            replaceLabel.textContent = input.files.length ? 'Replace file' : 'Choose file';
        }

        function removeDocument(documentKey) {
            const input = document.querySelector(`[data-document-input="${documentKey}"]`);
            input.value = '';
            updateDocumentName(documentKey);
        }

        function setReviewValue(elementId, value) {
            document.getElementById(elementId).textContent = value || 'Not provided';
        }

        function renderReview() {
            const affiliation = document.getElementById('affiliation');
            const isStudent = affiliation.value === 'student';
            setReviewValue('review-name', `${document.getElementById('first_name').value} ${document.getElementById('last_name').value}`.trim());
            setReviewValue('review-email', document.getElementById('email').value);
            setReviewValue('review-affiliation', affiliation.selectedOptions[0]?.textContent);
            document.getElementById('review-student-number-row').hidden = !isStudent;
            if (isStudent) setReviewValue('review-student-number', document.getElementById('student_number').value);

            setReviewValue('review-plate', document.getElementById('plate_number').value);
            const vehicleType = document.getElementById('vehicle_type');
            setReviewValue('review-type', vehicleType.value === 'Other'
                ? document.getElementById('vehicle_type_other').value
                : vehicleType.value);
            setReviewValue('review-make-model', `${document.getElementById('vehicle_make').value} ${document.getElementById('vehicle_model').value}`.trim());
            setReviewValue('review-color', document.getElementById('vehicle_color').value);
    setReviewValue('review-or-expiry', document.getElementById('or_expiry_date').value);

            const documentNames = [
                ['or_cr', 'OR/CR photocopy'],
                ['university_id', 'University ID'],
                ...(isStudent ? [['student_id', 'Student ID / student number proof']] : []),
                ['photo', '2×2 identification photo'],
            ];
            const documentList = document.getElementById('review-documents');
            documentList.replaceChildren();

            documentNames.forEach(([key, label]) => {
                const file = document.querySelector(`[data-document-input="${key}"]`).files[0];
                const item = document.createElement('li');
                item.textContent = `${label}: ${file?.name ?? 'No file selected'}`;
                documentList.append(item);
            });
        }

        function goToReview() {
            vehicleContinueAttempted = true;
            updateContinueButtons();

            if (!validatePanel(document.querySelector('[data-step-panel="2"]'))) {
                return;
            }

            renderReview();
            goToStep(3);
        }

        document.querySelectorAll('#registration-form input, #registration-form select, #registration-form textarea').forEach((field) => {
            field.addEventListener('input', updateContinueButtons);
            field.addEventListener('change', updateContinueButtons);
        });

        toggleStudentNumber();
        toggleVehicleTypeOther();
        updateContinueButtons();
    </script>

    <dialog id="approval-modal" aria-labelledby="approval-modal-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#e8dfce] bg-white p-0 text-[#241a1d] shadow-2xl backdrop:bg-[#241a1d]/60">
        <div class="p-6 sm:p-8">
            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#f3ead3] text-[#8b6b22]">
                <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"></path>
                </svg>
            </div>
            <p class="text-xs font-semibold tracking-[.16em] text-[#8b6b22]">APPLICATION SUBMITTED</p>
            <h2 id="approval-modal-title" class="mt-2 text-2xl font-semibold tracking-tight text-[#35101a]">Your account is under review</h2>
            <p class="mt-3 text-sm leading-6 text-[#766a6d]">Your account and vehicle application have been submitted for administrator review. Once approved, an activation link will be sent to your registered email address. Use the link to activate your account and sign in.</p>
            <button type="button" onclick="document.getElementById('approval-modal').close()" class="mt-6 w-full cursor-pointer rounded-xl bg-[#5b1725] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-lg active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Got it</button>
        </div>
    </dialog>

    @if (session('status'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('approval-modal')?.showModal();
            });
        </script>
    @endif

    @if ($errors->any())
        <dialog id="registration-errors-modal" aria-labelledby="registration-errors-title" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-[#e8dfce] bg-white p-0 text-[#241a1d] shadow-2xl backdrop:bg-[#241a1d]/60">
            <div class="p-6 sm:p-8">
                <p class="text-xs font-semibold tracking-[.16em] text-[#800000]">PLEASE CHECK YOUR APPLICATION</p>
                <h2 id="registration-errors-title" class="mt-2 text-2xl font-semibold tracking-tight text-[#35101a]">We couldn't submit it yet</h2>
                <p class="mt-3 text-sm leading-6 text-[#766a6d]">Please fix the following and try again:</p>
                <ul class="mt-3 list-inside list-disc space-y-1 text-sm text-[#5b1725]">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" onclick="document.getElementById('registration-errors-modal').close()" class="mt-6 w-full cursor-pointer rounded-xl bg-[#5b1725] px-4 py-3 text-sm font-semibold text-white shadow-md transition duration-200 ease-out hover:-translate-y-0.5 hover:bg-[#45111d] hover:shadow-lg active:translate-y-0 active:scale-[.98] focus:outline-none focus:ring-4 focus:ring-[#d9b451]/30">Review application</button>
            </div>
        </dialog>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                document.getElementById('registration-errors-modal')?.showModal();
            });
        </script>
    @endif

    <p class="mt-6 text-center text-sm text-[#766a6d]">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-[#6b1e2d] underline decoration-[#d9b451] decoration-2 underline-offset-4 transition hover:text-[#8b6b22]">Sign in</a></p>
<script>
    function toggleFacultyStaffId() {
        const affiliation = document.getElementById('affiliation').value;
        const section = document.getElementById('faculty-staff-id-section');
        const input = document.getElementById('faculty_staff_id');
        const label = document.getElementById('faculty-staff-id-label');
        const labels = { faculty: 'Faculty ID number', staff: 'Staff ID number' };
        const isFacultyOrStaff = Object.hasOwn(labels, affiliation);

        section.hidden = !isFacultyOrStaff;
        input.disabled = !isFacultyOrStaff;
        input.required = isFacultyOrStaff;

        if (isFacultyOrStaff) {
            label.textContent = labels[affiliation];
            input.placeholder = `Enter your ${labels[affiliation].toLowerCase()}`;
        }
    }

    const renderOriginalReview = window.renderReview;
    window.renderReview = function () {
        renderOriginalReview();

        const affiliation = document.getElementById('affiliation').value;
        const labels = { faculty: 'Faculty ID number', staff: 'Staff ID number' };
        const row = document.getElementById('review-faculty-staff-id-row');
        const showId = Object.hasOwn(labels, affiliation);

        row.hidden = !showId;

        if (showId) {
            document.getElementById('review-faculty-staff-id-label').textContent = labels[affiliation];
            setReviewValue('review-faculty-staff-id', document.getElementById('faculty_staff_id').value);
        }
    };

    window.togglePasswordVisibility = function (inputId, button) {
        const input = document.getElementById(inputId);
        const isRevealing = input.type === 'password';
        const eyeOpen = button.querySelector('[data-eye-open]');
        const eyeClosed = button.querySelector('[data-eye-closed]');

        input.type = isRevealing ? 'text' : 'password';
        button.setAttribute('aria-label', isRevealing ? 'Hide password' : 'Show password');
        button.setAttribute('aria-pressed', String(isRevealing));

        eyeOpen.classList.toggle('scale-100', !isRevealing);
        eyeOpen.classList.toggle('opacity-100', !isRevealing);
        eyeOpen.classList.toggle('scale-75', isRevealing);
        eyeOpen.classList.toggle('opacity-0', isRevealing);
        eyeOpen.classList.toggle('rotate-12', isRevealing);
        eyeOpen.classList.toggle('rotate-0', !isRevealing);

        eyeClosed.classList.toggle('scale-100', isRevealing);
        eyeClosed.classList.toggle('opacity-100', isRevealing);
        eyeClosed.classList.toggle('-rotate-12', !isRevealing);
        eyeClosed.classList.toggle('rotate-0', isRevealing);
        eyeClosed.classList.toggle('scale-75', !isRevealing);
        eyeClosed.classList.toggle('opacity-0', !isRevealing);
    };

    toggleFacultyStaffId();
</script>
</x-layouts.auth>
