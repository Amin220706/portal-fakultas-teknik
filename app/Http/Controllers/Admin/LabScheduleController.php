<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\LabScheduleRequest;
use App\Models\Laboratory;
use App\Models\LabSchedule;

class LabScheduleController extends CrudController
{
    protected string $model = LabSchedule::class;

    protected string $requestClass = LabScheduleRequest::class;

    protected string $title = 'Jadwal Peminjaman Lab';

    protected string $subtitle = 'Kelola jadwal peminjaman laboratorium.';

    protected string $icon = 'calendar_month';

    protected string $routeName = 'admin.lab-schedules';

    protected string $orderColumn = 'date';

    protected string $orderDirection = 'desc';

    /** @var list<string> */
    protected array $relations = ['laboratory'];

    /** @var list<string> */
    protected array $booleanFields = [];

    /** @var list<string> */
    protected array $searchColumns = ['activity', 'borrower', 'status', 'notes'];

    /** @var list<array<string, mixed>> */
    protected array $columns = [
        ['label' => 'Laboratorium', 'value' => 'laboratory.name'],
        ['label' => 'Kegiatan', 'value' => 'activity'],
        ['label' => 'Peminjam', 'value' => 'borrower'],
        ['label' => 'Tanggal', 'value' => 'date', 'type' => 'date'],
        ['label' => 'Waktu', 'value' => 'time_range'],
        ['label' => 'Status', 'value' => 'status', 'type' => 'status'],
    ];

    /** @var list<array<string, mixed>> */
    protected array $fields = [
        ['name' => 'laboratory_id', 'label' => 'Laboratorium', 'type' => 'laboratory', 'required' => true],
        ['name' => 'activity', 'label' => 'Kegiatan', 'type' => 'text', 'required' => true],
        ['name' => 'borrower', 'label' => 'Peminjam', 'type' => 'text', 'required' => true],
        ['name' => 'date', 'label' => 'Tanggal', 'type' => 'date', 'required' => true],
        ['name' => 'start_time', 'label' => 'Waktu Mulai', 'type' => 'time', 'col' => 'half'],
        ['name' => 'end_time', 'label' => 'Waktu Selesai', 'type' => 'time', 'col' => 'half'],
        [
            'name' => 'status',
            'label' => 'Status',
            'type' => 'select',
            'required' => true,
            'options' => [
                LabSchedule::STATUS_PENDING => LabSchedule::STATUS_PENDING,
                LabSchedule::STATUS_APPROVED => LabSchedule::STATUS_APPROVED,
                LabSchedule::STATUS_REJECTED => LabSchedule::STATUS_REJECTED,
            ],
        ],
        ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea'],
    ];

    /**
     * @return array<string, mixed>
     */
    protected function viewConfig(): array
    {
        return array_merge(parent::viewConfig(), [
            'laboratoryOptions' => Laboratory::query()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }
}
