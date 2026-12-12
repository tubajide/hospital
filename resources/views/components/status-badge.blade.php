@props(['status'])

@php
    $map = [
        'pending' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'Pending'],
        'confirmed' => ['bg-teal-50 text-teal-800 border-teal-200/80', 'Confirmed'],
        'in_progress' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'In Consultation'],
        'completed' => ['bg-emerald-50 text-emerald-800 border-emerald-200/80', 'Completed'],
        'cancelled' => ['bg-stone-100 text-stone-600 border-stone-200', 'Cancelled'],
        'active' => ['bg-emerald-50 text-emerald-800 border-emerald-200/80', 'Active'],
        'refill_requested' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'Refill Requested'],
        'available' => ['bg-emerald-50 text-emerald-800 border-emerald-200/80', 'Available'],
        'in_consultation' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'In Consultation'],
        'on_rounds' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'On Rounds'],
        'off_duty' => ['bg-stone-100 text-stone-600 border-stone-200', 'Off Duty'],
        'urgent' => ['bg-rose-50 text-rose-800 border-rose-200/80', 'Urgent'],
        'routine' => ['bg-stone-100 text-zinc-700 border-stone-200', 'Routine'],
        'in_person' => ['bg-stone-100 text-zinc-700 border-stone-200', 'In-Person'],
        'follow_up' => ['bg-teal-50 text-teal-800 border-teal-200/80', 'Follow-Up'],
        'telehealth' => ['bg-indigo-50 text-indigo-800 border-indigo-200/80', 'Telehealth'],
        'consultation' => ['bg-teal-50 text-teal-800 border-teal-200/80', 'Consultation'],
        'lab_result' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'Lab Result'],
        'imaging' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'Imaging'],
        'discharge' => ['bg-stone-100 text-zinc-700 border-stone-200', 'Discharge'],
        'occupied' => ['bg-rose-50 text-rose-800 border-rose-200/80', 'Occupied'],
        'cleaning' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'Cleaning'],
        'unpaid' => ['bg-rose-50 text-rose-800 border-rose-200/80', 'Unpaid'],
        'paid' => ['bg-emerald-50 text-emerald-800 border-emerald-200/80', 'Paid'],
        'waived' => ['bg-teal-50 text-teal-800 border-teal-200/80', 'Maternal Waiver'],
        'ordered' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'Ordered'],
        'sample_collected' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'Sample Collected'],
        'scheduled' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'Scheduled'],
        'antenatal' => ['bg-teal-50 text-teal-800 border-teal-200/80', 'Antenatal'],
        'immunization' => ['bg-indigo-50 text-indigo-800 border-indigo-200/80', 'Immunization'],
        'hematology' => ['bg-rose-50 text-rose-800 border-rose-200/80', 'Hematology'],
        'urinalysis' => ['bg-amber-50 text-amber-800 border-amber-200/80', 'Urinalysis'],
        'microbiology' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'Microbiology'],
        'sochema' => ['bg-teal-50 text-teal-800 border-teal-200/80', 'SOCHEMA'],
        'nhia' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'NHIA'],
        'waiver' => ['bg-emerald-50 text-emerald-800 border-emerald-200/80', 'State Waiver'],
        'cash' => ['bg-stone-100 text-zinc-700 border-stone-200', 'Cash'],
        'transfer' => ['bg-stone-100 text-zinc-700 border-stone-200', 'Bank Transfer'],
        'clinic_hours' => ['bg-sky-50 text-sky-800 border-sky-200/80', 'Clinic Hours'],
        'emergency' => ['bg-rose-50 text-rose-800 border-rose-200/80', 'Emergency'],
        'general' => ['bg-stone-100 text-zinc-700 border-stone-200', 'General'],
    ];
    [$classes, $label] = $map[$status] ?? ['bg-stone-100 text-stone-700 border-stone-200', ucfirst(str_replace('_', ' ', (string) $status))];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium border {$classes}"]) }}>
    {{ $label }}
</span>
