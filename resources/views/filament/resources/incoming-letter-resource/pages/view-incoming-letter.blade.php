<x-filament::page>
    <x-filament::section>
        <x-filament::grid :columns="2">
            <x-filament::section>
                <x-filament::key-value :data="[
                    'Nomor Agenda' => $record->agenda_number,
                    'Nomor Surat' => $record->letter_number,
                    'Tanggal Surat' => $record->letter_date->format('d M Y'),
                    'Pengirim' => $record->sender_name,
                    'Perihal' => $record->subject,
                    'Tanggal Terima' => $record->received_date->format('d M Y'),
                    'Status' => $record->status,
                    'Klasifikasi' => $record->classification_letter,
                    'Kategori' => $record->category_letter,
                    'Resume Disposisi' => $record->resume,
                ]" />
            </x-filament::section>

            <x-filament::section>
                <iframe src="{{ asset('storage/' . $record->attachment) }}"
                        style="width: 100%; height: 500px;"
                        frameborder="0"></iframe>
            </x-filament::section>
        </x-filament::grid>
    </x-filament::section>

    <x-filament::section>
        <livewire:filament.resources.incoming-letter-resource.relation-managers.recipients-relation-manager
            :ownerRecord="$record"
            :pageClass="get_class($this)" />
    </x-filament::section>
</x-filament::page>
