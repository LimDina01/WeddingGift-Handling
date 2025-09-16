@extends('layouts.app')

@section('content')
<div class="container">
	<div class="d-flex align-items-center justify-content-between mb-3">
		<h1 class="h3 m-0">Gifts</h1>
		<a class="btn btn-primary" href="{{ route('gifts.create') }}">Add Gift</a>
	</div>

	<div class="row g-3 mb-3">
		<div class="col-md-4">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div class="fw-bold">Total USD</div>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-money-toggle="totalUSD" onclick="toggleMoneyGroup('totalUSD')">Hide</button>
					</div>
					<div class="fs-4" data-money-group="totalUSD">${{ number_format($totalUSD, 2) }}</div>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div class="fw-bold">Total KHR</div>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-money-toggle="totalKHR" onclick="toggleMoneyGroup('totalKHR')">Hide</button>
					</div>
					<div class="fs-4" data-money-group="totalKHR">{{ number_format($totalKHR) }} ៛</div>
				</div>
			</div>
		</div>
        <div class="col-md-4">
			<div class="card">
				<div class="card-body">
					<div class="d-flex justify-content-between align-items-center">
						<div class="fw-bold">Summary (USD + KHR / {{ number_format($exchangeRate) }})</div>
						<button type="button" class="btn btn-sm btn-outline-secondary" data-money-toggle="combinedUSD" onclick="toggleMoneyGroup('combinedUSD')">Hide</button>
					</div>
					<div class="fs-4" data-money-group="combinedUSD">${{ number_format($combinedTotalUSD, 2) }}</div>
				</div>
			</div>
		</div>
	</div>



	<div class="card">
		<div class="card-body p-2">
            <div class="d-flex justify-content-end p-0">
                <button type="button" class="btn btn-sm btn-outline-secondary" data-money-toggle="tableMoney" onclick="toggleMoneyGroup('tableMoney')">Hide table amounts</button>
            </div>
			<div class="table-responsive ">
				<table id="giftsTable" class="table table-striped table-hover m-0">
					<thead class="table-light">
						<tr>
							<th>ID</th>
							<th>Guest</th>
							<th>USD</th>
							<th>KHR</th>
							<th>Source</th>
							<th>Photos</th>
							<th>Other</th>
							<th>Created</th>
							<th>Actions</th>
						</tr>
					</thead>
					<tbody>
					@forelse($gifts as $gift)
						<tr>
							<td>{{ $gift->id }}</td>
							<td>{{ $gift->guest_name ?? 'Unknown' }}</td>
							<td><span data-money-group="tableMoney">${{ number_format($gift->usd_amount, 2) }}</span></td>
							<td><span data-money-group="tableMoney">{{ number_format($gift->khr_amount) }} ៛</span></td>
							<td>{{ $gift->source }}</td>
							<td>
								@php($first = $gift->photos->first())
								@if($first)
									<a href="#photoModal-{{ $gift->id }}" data-bs-toggle="modal">
										<img src="{{ asset('storage/'.$first->path) }}" alt="photo" width="60" class="img-thumbnail me-2">
									</a>
									<span class="badge text-bg-secondary">{{ $gift->photos->count() }}</span>
								@else
									<span class="text-muted">—</span>
								@endif
							</td>
							<td>{{ $gift->other }}</td>
							<td>{{ $gift->created_at->format('Y-m-d H:i') }}</td>
							<td>
								<a href="{{ route('gifts.edit', $gift) }}" class="btn btn-sm btn-outline-primary">Edit</a>
							</td>
						</tr>

						{{-- Modal for this gift --}}
						<div class="modal fade" id="photoModal-{{ $gift->id }}" tabindex="-1" aria-hidden="true">
							<div class="modal-dialog modal-dialog-centered modal-md">
								<div class="modal-content">
									<div class="modal-header">
										<h5 class="modal-title">Photos for {{ $gift->guest_name }}</h5>
										<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
									</div>
									<div class="modal-body">
										@if($gift->photos->isEmpty())
											<p class="text-muted">No photos.</p>
										@else
											<div id="carousel-{{ $gift->id }}" class="carousel slide" data-bs-ride="carousel">
												<div class="carousel-inner">
													@foreach($gift->photos as $idx => $photo)
														<div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
															<img src="{{ asset('storage/'.$photo->path) }}" class="d-block w-100" alt="photo" style="max-height:80vh; object-fit:contain;">
														</div>
													@endforeach
												</div>
												<button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $gift->id }}" data-bs-slide="prev">
													<span class="carousel-control-prev-icon" aria-hidden="true"></span>
													<span class="visually-hidden">Previous</span>
												</button>
												<button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $gift->id }}" data-bs-slide="next">
													<span class="carousel-control-next-icon" aria-hidden="true"></span>
													<span class="visually-hidden">Next</span>
												</button>
											</div>
										@endif
									</div>
								</div>
							</div>
						</div>
					@empty
						<tr><td colspan="8" class="text-center text-muted">No gifts yet.</td></tr>
					@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
<script>
$(function(){
	new DataTable('#giftsTable', {
		pageLength: 10,
		order: [[0, 'desc']]
	});
	// Re-apply money visibility in case DataTables redraws
	if (window.applyAllMoneyGroups) {
		setTimeout(window.applyAllMoneyGroups, 0);
	}
});
</script>
@endpush
