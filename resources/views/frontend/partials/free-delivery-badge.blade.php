@if ($product->free_delivery)
    <p class="d-flex flex-wrap align-items-center gap-2 mb-3">
        <span class="badge rounded-pill text-bg-success px-3 py-2">
            <i class="fa-solid fa-truck-fast me-1" aria-hidden="true"></i> Free Delivery
        </span>
        <span class="small">Add this product to get free delivery on your entire order.</span>
    </p>
@endif
