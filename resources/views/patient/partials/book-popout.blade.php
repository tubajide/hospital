@if(isset($doctors))
    <x-slide-popout id="popout-book-appointment"
                    title="Request an Appointment"
                    subtitle="Choose a physician, preferred date, and reason for your visit."
                    badge="Outpatient Booking">
        <form id="form-book-appointment" method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Attending Physician</label>
                <select name="doctor_id" required
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                    <option value="">Select a doctor...</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">
                            {{ $doc->name }} — {{ $doc->doctorProfile?->specialty }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Preferred Date</label>
                    <input type="date" name="scheduled_date" required
                           min="{{ now()->toDateString() }}"
                           value="{{ now()->addDay()->toDateString() }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Preferred Time</label>
                    <select name="scheduled_time" required
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                        @foreach(['09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '13:30', '14:00', '14:30', '15:00', '15:30', '16:00'] as $slot)
                            <option value="{{ $slot }}">{{ \Carbon\Carbon::createFromFormat('H:i', $slot)->format('g:i A') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Visit Format</label>
                <select name="visit_type" required
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15">
                    <option value="in_person">In-Person Clinic Visit</option>
                    <option value="follow_up">Follow-Up Review</option>
                    <option value="telehealth">Telehealth Video Visit</option>
                    <option value="urgent">Urgent Same-Week Assessment</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Reason for Visit / Chief Complaint</label>
                <textarea name="reason" rows="3" required placeholder="Briefly describe your symptoms, follow-up need, or questions..."
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700 focus:ring-2 focus:ring-teal-700/15"></textarea>
            </div>

            <div class="p-3 rounded-md bg-[#FAF9F6] border border-stone-200 text-xs text-stone-600 flex items-start gap-2.5">
                <i class="fa-solid fa-circle-info text-teal-700 mt-0.5"></i>
                <span>For life-threatening emergencies, please dial 911 or proceed directly to the Emergency Department.</span>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-book-appointment"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 hover:bg-stone-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-book-appointment"
                    class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold flex items-center gap-2 cursor-pointer">
                <i class="fa-regular fa-calendar-plus text-[11px]"></i>
                Confirm Request
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endif
