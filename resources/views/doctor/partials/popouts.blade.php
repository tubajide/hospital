{{-- Reusable Doctor Portal Slide-Over Popouts --}}
@if(isset($patients))
    {{-- 1. Write Prescription Slide-Over --}}
    <x-slide-popout id="popout-new-rx"
                    title="Issue New Prescription"
                    subtitle="Electronic order will appear immediately in the patient's chart."
                    badge="Rx Order">
        <form id="form-new-rx" method="POST" action="{{ route('doctor.prescriptions.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Patient</label>
                <select name="patient_id" required
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                    <option value="">Select patient...</option>
                    @foreach($patients as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->name }} ({{ $pt->patientProfile?->mrn }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Medication Name</label>
                <input type="text" name="medication_name" required placeholder="e.g. Amoxicillin, Lisinopril"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Dosage / Form</label>
                    <input type="text" name="dosage" required placeholder="e.g. 10 mg Tablet"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Duration</label>
                    <input type="text" name="duration" required placeholder="e.g. 30 days (2 refills)"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Frequency / Sig</label>
                <input type="text" name="frequency" required placeholder="e.g. Once daily in the morning with water"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Clinical Instructions</label>
                <textarea name="instructions" rows="3" placeholder="Special precautions, food interactions, or monitoring guidance..."
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15"></textarea>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-new-rx"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 hover:bg-stone-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-new-rx"
                    class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-signature text-[11px]"></i>
                Sign &amp; Issue Rx
            </button>
        </x-slot:footer>
    </x-slide-popout>

    {{-- 2. Log Clinical Record & Vitals Slide-Over --}}
    <x-slide-popout id="popout-new-record"
                    title="Log Clinical Record &amp; Vitals"
                    subtitle="Document encounter findings, vital signs, and treatment plan."
                    badge="EHR Entry"
                    size="max-w-xl">
        <form id="form-new-record" method="POST" action="{{ route('doctor.records.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Patient</label>
                    <select name="patient_id" required
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                        <option value="">Select patient...</option>
                        @foreach($patients as $pt)
                            <option value="{{ $pt->id }}">{{ $pt->name }} ({{ $pt->patientProfile?->mrn }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Record Type</label>
                    <select name="record_type" required
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                        <option value="consultation">Consultation Note</option>
                        <option value="lab_result">Laboratory Result</option>
                        <option value="imaging">Imaging / Diagnostic</option>
                        <option value="discharge">Discharge Summary</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Primary Diagnosis / Impression</label>
                <input type="text" name="diagnosis" required placeholder="e.g. Essential Hypertension (I10) — Stable"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
            </div>

            {{-- Vitals Grid --}}
            <div class="p-3.5 rounded-md bg-[#FAF9F6] border border-stone-200">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-500 mb-2.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-heart-pulse text-teal-700"></i>
                    Vital Signs (Optional)
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">BP (mmHg)</label>
                        <input type="text" name="blood_pressure" placeholder="120/78"
                               class="w-full px-2.5 py-1.5 text-sm tabular-nums-mono bg-white border border-stone-300 rounded focus:outline-none focus:border-teal-700">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Heart Rate (bpm)</label>
                        <input type="number" name="heart_rate" placeholder="72"
                               class="w-full px-2.5 py-1.5 text-sm tabular-nums-mono bg-white border border-stone-300 rounded focus:outline-none focus:border-teal-700">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Temp (°C)</label>
                        <input type="number" step="0.1" name="temperature" placeholder="36.7"
                               class="w-full px-2.5 py-1.5 text-sm tabular-nums-mono bg-white border border-stone-300 rounded focus:outline-none focus:border-teal-700">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">SpO2 (%)</label>
                        <input type="number" name="spo2" placeholder="99"
                               class="w-full px-2.5 py-1.5 text-sm tabular-nums-mono bg-white border border-stone-300 rounded focus:outline-none focus:border-teal-700">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Weight (kg)</label>
                        <input type="number" step="0.1" name="weight_kg" placeholder="70.5"
                               class="w-full px-2.5 py-1.5 text-sm tabular-nums-mono bg-white border border-stone-300 rounded focus:outline-none focus:border-teal-700">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Presenting Symptoms / Subjective</label>
                <textarea name="symptoms" rows="2" placeholder="Patient reported symptoms and clinical history..."
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15"></textarea>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Assessment &amp; Treatment Plan</label>
                <textarea name="treatment_plan" rows="3" placeholder="Follow-up instructions, medication changes, diagnostic orders..."
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15"></textarea>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-new-record"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 hover:bg-stone-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-new-record"
                    class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                Save Clinical Record
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endif

{{-- 3. Appointment Triage & Notes Slide-Over (Populated via JS) --}}
<x-slide-popout id="popout-triage-apt"
                title="Appointment Triage &amp; Notes"
                subtitle="Update visit status, exam room, and clinical encounter notes."
                badge="Encounter">
    <div id="triage-apt-summary" class="mb-5 p-4 rounded-md bg-[#FAF9F6] border border-stone-200 space-y-2 text-sm">
        <div class="flex items-center justify-between">
            <span id="triage-code" class="tabular-nums-mono text-xs font-semibold text-teal-800">APT-0000</span>
            <span id="triage-time" class="tabular-nums-mono text-xs text-stone-500"></span>
        </div>
        <div id="triage-patient" class="font-semibold text-zinc-900"></div>
        <div id="triage-reason" class="text-xs text-stone-600 leading-relaxed"></div>
    </div>

    <form id="form-triage-apt" method="POST" action="" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
            <label class="block text-xs font-medium text-stone-700 mb-1">Encounter Status</label>
            <select id="triage-status" name="status" required
                    class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                <option value="pending">Pending Confirmation</option>
                <option value="confirmed">Confirmed</option>
                <option value="in_progress">In Consultation</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-stone-700 mb-1">Exam Room / Clinic Location</label>
            <input type="text" id="triage-room" name="room_number" placeholder="Suite 304B"
                   class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
        </div>

        <div>
            <label class="block text-xs font-medium text-stone-700 mb-1">Physician Notes</label>
            <textarea id="triage-notes" name="doctor_notes" rows="4" placeholder="Add pre-visit or post-visit notes..."
                      class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15"></textarea>
        </div>
    </form>

    <x-slot:footer>
        <button type="button" data-close-popout="popout-triage-apt"
                class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 hover:bg-stone-50 cursor-pointer">
            Close
        </button>
        <button type="submit" form="form-triage-apt"
                class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
            Update Encounter
        </button>
    </x-slot:footer>
</x-slide-popout>

@push('scripts')
<script>
    window.openAppointmentTriage = function (apt) {
        const form = document.getElementById('form-triage-apt');
        if (!form) return;
        form.action = apt.update_url;
        document.getElementById('triage-code').textContent = apt.code;
        document.getElementById('triage-time').textContent = apt.time;
        document.getElementById('triage-patient').textContent = apt.patient + ' · ' + apt.mrn;
        document.getElementById('triage-reason').textContent = apt.reason;
        document.getElementById('triage-status').value = apt.status;
        document.getElementById('triage-room').value = apt.room || '';
        document.getElementById('triage-notes').value = apt.notes || '';
        window.openPopout('popout-triage-apt');
    };
</script>
@endpush
