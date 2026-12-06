<datalist id="client_name">
    @foreach ($client_data as $client_data_cols)
        <option label="{{ $client_data_cols->client_name }}" data-id="{{ $client_data_cols->client_id }}" value="{{ $client_data_cols->client_name }}"></option>
    @endforeach
</datalist>

<datalist id="update_client_name">
    @foreach ($client_data as $client_data_cols)
        <option label="{{ $client_data_cols->client_name }}" data-id="{{ $client_data_cols->client_id }}" value="{{ $client_data_cols->client_name }}"></option>
    @endforeach
</datalist>

<datalist id="plate_no_list">
    @foreach ($plate_no as $plate_no_cols)
        <option value="{{ $plate_no_cols->plate_no }}"></option>
    @endforeach
</datalist>

<datalist id="drivers_list">
    @foreach ($drivers_name as $drivers_name_cols)
        <option value="{{ $drivers_name_cols->drivers_name }}"></option>
    @endforeach
</datalist>

<datalist id="product_list">
    @foreach ($product_data as $product_data_cols)
        <option label="₱ {{ $product_data_cols->product_price }} | {{ $product_data_cols->product_name }}" data-id="{{ $product_data_cols->product_id }}" data-price="{{ $product_data_cols->product_price }}" value="{{ $product_data_cols->product_name }}"></option>
    @endforeach
</datalist>
