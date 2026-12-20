{{--
    <x-strux::stat-cluster.supporting> — Secondary stat in a stat-cluster.

    Thin wrapper over <x-strux::stat size="sm" align="center">, with the label and value
    sized down to act as a supporting metric next to the primary.

    Props
        value         string|int                                       required
        label         string                                           required

    Examples
        <x-strux::stat-cluster.supporting value="6" label="In group" />
        <x-strux::stat-cluster.supporting value="5" label="Policy" />
--}}
@props(['value', 'label'])

<x-strux::stat
    :value="$value"
    :label="$label"
    size="sm"
    align="center"
    {{ $attributes }}
/>
