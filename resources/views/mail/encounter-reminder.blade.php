<!DOCTYPE html>
<html>
<body>
    <h2>Upcoming Encounter</h2>

    <p>
        You have an upcoming encounter with
        <strong>{{ $encounter->patient->first_name }} {{ $encounter->patient->last_name }}</strong>
        on <strong>{{ $encounter->visit_date }}</strong>.
    </p>

    @if ($encounter->reason)
        <p><strong>Reason:</strong> {{ $encounter->reason }}</p>
    @endif

    <p>
        Thanks,<br>
        {{ config('app.name') }}
    </p>
</body>
</html>
