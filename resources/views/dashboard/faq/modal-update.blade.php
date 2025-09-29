<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="font-weight-bolder text-info text-gradient">Update Products</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
      
        <form action="{{ route('products.update', ['products' => $products_info['id']]) }}" method="post" enctype="multipart/form-data">
          {{ method_field('PUT') }}

          @include('dashboard.products.form')

          <button type="submit" class="btn btn-round bg-gradient-info btn-lg w-100 mt-4 mb-0">
            <span class="btn-inner--text">Submit</span>
          </button>
        </form>

      </div>
    </div>
  </div>
</div>