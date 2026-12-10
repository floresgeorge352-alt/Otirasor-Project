<tbody id="employee-table-body">
    @forelse($employees as $employee)
        <tr>
            <td>
                <span class="number">
                    {{ $employees->firstItem() + $loop->index }}
                </span>
            </td>
            <td>
                <button
                    type="button"
                    class="emp-link employee-name"
                    data-employee-id="{{ $employee->id }}"
                    title="Tingnan ang attendance ngayong buwan"
                >
                    {{ $employee->name }}
                </button>
            </td>
            <td><span class="email">{{ $employee->email }}</span></td>
            <td>
                @php
                    $pos = $employee->position ?? 'General Staff';
                    $badgeStyle = match($pos) {
                        'Front Desk / Cashier' => 'background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd;',
                        'Housekeeping / Cleaning Staff' => 'background: #fef3c7; color: #92400e; border: 1px solid #fcd34d;',
                        'Lifeguard / Pool Attendant' => 'background: #ecfeff; color: #0e7490; border: 1px solid #a5f3fc;',
                        'Maintenance & Facility' => 'background: #f3e8ff; color: #6b21a8; border: 1px solid #d8b4fe;',
                        'Resort Supervisor / Manager' => 'background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0;',
                        default => 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;',
                    };
                    $icon = match($pos) {
                        'Front Desk / Cashier' => '🛎️',
                        'Housekeeping / Cleaning Staff' => '🧹',
                        'Lifeguard / Pool Attendant' => '🏊',
                        'Maintenance & Facility' => '🛠️',
                        'Resort Supervisor / Manager' => '👔',
                        default => '👤',
                    };
                @endphp
                <span class="role" style="{{ $badgeStyle }} padding: 4px 10px; border-radius: 20px; font-weight: 700; font-size: 12px; display: inline-block;">
                    {{ $icon }} {{ $pos }}
                </span>
            </td>
            <td>
                @if($employee->status === 'Active')
                    <span class="status status-active">● Active</span>
                @else
                    <span class="status status-inactive">● Inactive</span>
                @endif
            </td>
            <td>
                <button
                    type="button"
                    class="qr-btn"
                    onclick="showQrCode(
                        {{ Js::from((string) $employee->id) }},
                        {{ Js::from($employee->name) }}
                    )"
                >
                    📱 QR Code
                </button>
            </td>
            <td>
                <div class="actions">
                    <a
                        href="{{ route('admin.employees.edit', $employee) }}"
                        class="edit-btn"
                    >
                        ✏️ Edit
                    </a>
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" style="text-align: center; padding: 30px; color: #6b7280;">
                No employees match your search or filter.
            </td>
        </tr>
    @endforelse
</tbody>