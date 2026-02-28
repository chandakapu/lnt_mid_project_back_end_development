@props([
    'columns' => [],
    'rows' => [],
    'emptyMessage' => 'No data available',
    'class' => '',
])

<div class="table-container {{ $class }}" {{ $attributes }}>
    <table class="table">
        @if(count($columns) > 0)
            <thead>
                <tr>
                    @foreach($columns as $column)
                        <th class="{{ $column['class'] ?? '' }}" 
                            @if(isset($column['width'])) style="width: {{ $column['width'] }}" @endif>
                            {{ $column['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>
        @endif
        
        <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($columns as $column)
                        <td class="{{ $column['class'] ?? '' }}">
                            @if(isset($column['render']))
                                {!! $column['render']($row) !!}
                            @elseif(isset($column['key']) && is_array($row))
                                {{ data_get($row, $column['key']) }}
                            @elseif(is_object($row) && isset($column['key']))
                                {{ data_get($row, $column['key']) }}
                            @else
                                {{ $row }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}" class="py-12">
                        <div class="empty-state">
                            <svg class="empty-state-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                            <p class="empty-state-title">No Data</p>
                            <p class="empty-state-description">{{ $emptyMessage }}</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
