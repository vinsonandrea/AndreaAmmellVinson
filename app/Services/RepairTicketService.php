<?php

namespace App\Services;

use App\Models\RepairTicket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;

class RepairTicketService
{
    public function count(): int
    {
        return RepairTicket::query()->count();
    }

    public function getRecords(): Collection
    {
        return RepairTicket::query()
            ->with([
                'subscriber:subscriber_account,subscriber_name',
                'fiberCabinet:cabinet_code,fault_location',
                'technicianTeam:team_id,technician_team',
            ])
            ->latest('created_at')
            ->get();
    }

    public function find(int $ticketId): RepairTicket
    {
        return RepairTicket::query()
            ->with([
                'subscriber:subscriber_account,subscriber_name',
                'fiberCabinet:cabinet_code,fault_location',
                'technicianTeam:team_id,technician_team',
                'repairLog:log_id,ticket_id',
            ])
            ->findOrFail($ticketId);
    }

    public function create(array $data): RepairTicket
    {
        $data = $this->sanitize($data);
        $repairLog = $this->extractRepairLog($data);
        $ticket = RepairTicket::create($data);
        $this->syncRepairLog($ticket, $repairLog);

        return $ticket;
    }

    public function update(RepairTicket $repairTicket, array $data): RepairTicket
    {
        $data = $this->sanitize($data);
        $repairLog = $this->extractRepairLog($data);
        $repairTicket->update($data);
        $this->syncRepairLog($repairTicket, $repairLog);

        return $repairTicket->refresh();
    }

    public function delete(RepairTicket $repairTicket): void
    {
        $repairTicket->delete();
    }

    private function sanitize(array $data): array
    {
        $data = array_intersect_key($data, array_flip([
            'ticket_number',
            'ticket_type',
            'subscriber_account',
            'cabinet_code',
            'team_id',
            'reported_issue',
            'ticket_status',
            'repair_start',
            'repair_end',
            'labor_hours',
        ]));

        foreach (['ticket_number', 'ticket_type', 'reported_issue', 'ticket_status'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $this->cleanText($data[$field]);
            }
        }

        foreach (['subscriber_account', 'cabinet_code'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = strtoupper($this->cleanText($data[$field]));
            }
        }

        foreach (['repair_start', 'repair_end'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $this->dateOnly($data[$field]);
            }
        }

        return $data;
    }

    private function extractRepairLog(array &$data): array
    {
        $log = [
            'repair_start' => $this->dateOnly($data['repair_start'] ?? null),
            'labor_hours' => (float) ($data['labor_hours'] ?? 0),
        ];

        unset($data['repair_start'], $data['labor_hours']);

        if (($data['ticket_status'] ?? '') === 'Resolved') {
            $log['repair_end'] = $this->dateOnly($data['repair_end'] ?? null) ?? now()->toDateString();
        } else {
            $log['repair_end'] = null;
        }

        unset($data['repair_end']);
        $log['repair_cost'] = $this->calculateRepairCost($log['labor_hours']);

        return $log;
    }

    private function calculateRepairCost(float $laborHours): float
    {
        return round($laborHours * config('fiber-optic.labor_rate_per_hour'), 2);
    }

    private function syncRepairLog(RepairTicket $ticket, array $data): void
    {
        $ticket->repairLog()->updateOrCreate(['ticket_id' => $ticket->ticket_id], $data);
    }

    private function cleanText(mixed $value): string
    {
        return Str::of($value)->stripTags()->trim()->toString();
    }

    private function cleanNullableText(mixed $value): ?string
    {
        $cleaned = $this->cleanText($value);

        return $cleaned === '' ? null : $cleaned;
    }

    private function dateOnly(mixed $value): ?string
    {
        $cleaned = $this->cleanNullableText($value);

        return $cleaned === null ? null : substr(str_replace('T', ' ', $cleaned), 0, 10);
    }
}
