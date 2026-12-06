@php($c=['pending'=>'secondary','processing'=>'warning text-dark','ready'=>'info text-dark','completed'=>'success','cancelled'=>'danger'][$s]??'secondary')
<span class="badge bg-{{ $c }}">{{ ucfirst($s) }}</span>
