{{-- resources/views/property_owner/properties/create.blade.php --}}
@extends('property_owner.dashboard')
@section('content')
  <h1>Add Property</h1>
  <form method="POST" action="{{ route('property_owner.property.store') }}">
    @csrf
    <label>Title <input type="text" name="title" required></label>
    <label>Type
      <select name="type" required>
        <option>Apartment</option>
        <option>House</option>
      </select>
    </label>
    <label>Address <input type="text" name="address" required></label>
    <label>City <input type="text" name="city" required></label>
    <label>Rent Amount <input type="number" step="0.01" name="rent_amount" required></label>
    <label>Status
      <select name="status" required>
        <option value="available">Available</option>
        <option value="occupied">Occupied</option>
        <option value="maintenance">Maintenance</option>
      </select>
    </label>
    <label>Description <textarea name="description"></textarea></label>
    <button type="submit">Save</button>
  </form>
@endsection