@props(['room'])
@php
    $showLab = $room->type === 'laboratorium'
        || ($room->floor === 'Belum diketahui' && $room->id % 2 === 0);
    $image = $showLab ? 'campus-computer-lab.png' : 'campus-classroom.png';
@endphp
<figure class="facility-image">
    <img src="{{ asset('assets/'.$image) }}"
         alt="{{ $showLab ? 'Ilustrasi laboratorium komputer kampus' : 'Ilustrasi ruang kelas kampus' }}"
         width="1672" height="941" loading="lazy" decoding="async">
    <figcaption>Ilustrasi</figcaption>
</figure>
