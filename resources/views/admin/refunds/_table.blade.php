<div class="table-container print-table">
    <table>
        <thead>
            <tr>
                <th style="width: 16%;">Date Processed</th>
                <th style="width: 12%;">Booking ID</th>
                <th style="width: 20%;">Guest Name</th>
                <th style="width: 14%;">Amount</th>
                @if($filter === 'rejected')
                    <th style="width: 38%;">Reason for Rejection</th>
                @else
                    <th style="width: 14%;">GCash Ref</th>
                    <th style="width: 16%;">Message to Customer</th>
                    <th style="width: 8%;">Proof</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($refunds as $refund)
                <tr>
                    <td data-label="Date Processed" style="white-space: nowrap;">
                        @if($refund->refunded_at)
                            {{ \Carbon\Carbon::parse($refund->refunded_at)->format('M d, Y h:i A') }}
                        @else
                            {{ \Carbon\Carbon::parse($refund->updated_at)->format('M d, Y h:i A') }}
                        @endif
                    </td>
                    <td data-label="Booking ID"><strong>#{{ $refund->id }}</strong></td>
                    <td data-label="Guest Name">{{ $refund->guest_name }}</td>
                    <td data-label="Amount" style="font-weight: 700; color: #059669;" class="amount-cell">
                        ₱{{ number_format($refund->net_total, 2) }}
                    </td>

                    @if($filter === 'rejected')
                        <td data-label="Reason" style="color: #dc2626;">{{ $refund->refund_notes ?? 'No reason provided.' }}</td>
                    @else
                        <td data-label="GCash Ref">{{ $refund->refund_reference ?? '—' }}</td>
                        <td data-label="Message">{{ $refund->refund_message ?? '—' }}</td>
                        <td data-label="Proof" class="proof-cell">
                            @if($refund->refund_proof)
                                <a href="{{ asset('storage/' . $refund->refund_proof) }}" target="_blank" class="proof-btn no-print">📄 View Proof</a>
                                <span class="print-only" style="display: none; font-size: 12px; font-weight: bold;">Available</span>
                            @else
                                <span class="no-proof">No File</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="empty-row" style="text-align: center; padding: 40px; color: #6b7280;">
                        <strong>No {{ $filter === 'rejected' ? 'rejected' : 'successful' }} refunds found.</strong><br>
                        @if($search ?? '')
                            No results match your search: "{{ $search }}"
                        @endif
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="pagination-wrapper no-print">
    {{ $refunds->links() }}
</div>