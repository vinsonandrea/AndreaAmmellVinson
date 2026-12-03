<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RepairTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cleanText = fn ($value) => is_string($value) ? trim(strip_tags($value)) : $value;
        $cleanCode = fn ($value) => is_string($value) ? strtoupper($cleanText($value)) : $value;

        $this->merge([
            'ticket_number' => $cleanText($this->input('ticket_number')),
            'ticket_type' => $cleanText($this->input('ticket_type')),
            'subscriber_account' => $cleanCode($this->input('subscriber_account')),
            'cabinet_code' => $cleanCode($this->input('cabinet_code')),
            'reported_issue' => $cleanText($this->input('reported_issue')),
        ]);
    }

    public function rules(): array
    {
        $ticket = $this->route('repairTicket');

        return [
            'ticket_number' => [
                'required',
                'string',
                'max:100',
                'regex:/^[A-Za-z0-9][A-Za-z0-9_-]*$/',
                Rule::unique('repair_tickets', 'ticket_number')
                    ->ignore($ticket?->ticket_id, 'ticket_id'),
            ],
            'ticket_type' => ['nullable', 'string', 'max:100'],
            'subscriber_account' => ['required', 'string', 'exists:subscribers,subscriber_account'],
            'cabinet_code' => ['required', 'string', 'exists:fiber_cabinets,cabinet_code'],
            'team_id' => ['required', 'integer', 'exists:technician_teams,team_id'],
            'reported_issue' => ['required', 'string', 'max:10000'],
            'ticket_status' => ['required', 'string', 'in:Open,Assigned,In Progress,Resolved,Closed'],
            'repair_start' => ['nullable', 'date_format:Y-m-d'],
            'repair_end' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:repair_start'],
            'labor_hours' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}