@extends('frontend.templates.frontend')
@section('content')
    <style type="text/css">
        .img-responsive {
            width: -webkit-fill-available;
            height: 280px;
        }

        #image-preview-container {
            max-width: 100%;
            text-align: center;
            display: none;
            /* Hide the container by default */
        }
    </style>
    <div id="main-content">
        <!-- inner page content -->
        <section class="inner-page-wrap pay-per-minute-wrapper">
            <div class="container">
                <div class="row">
                    <div class="col-6">
                        <h2 class="box-title">Portfolio Gallery</h2>
                    </div>
                    <div class="col-6">
                        <a href="#" data-toggle="modal" data-target="#portfolioModal"
                            class="btn btn-default message-btn"><img src="{{ asset('frontend/images/plus-icon.png') }}"
                                alt="" class="img-fluid email-icon ">Add Photos</a>
                    </div>
                </div>
                <div class="row align-items-center">
                    @if (count($user_portfolio) > 0)
                        <?php $i = 0; ?>
                        @foreach ($user_portfolio as $key => $value)
                            <?php $i++;
                            $portfolio_id = Crypt::encrypt($value['id']);
                            ?>
                            {{-- <div class="col-md-3 col-sm-6 pr-1 pl-1 text-center mt-3">
                <div class="">
                  <a href="">
                    <img @if (changeMainUrl($value['portfolio_path'])) src="{{changeMainUrl($value['portfolio_path'])}}"  @else src="{{asset('/images/live_stream.jpg')}}" @endif width="265"></a>
                </div>
              </div> --}}
                            <div class="col-md-3 col-sm-6 pr-1 pl-1 text-center mt-3">
                                <div class="profile-box">
                                    <div id="animated-thumbnials">
                                        <a href="{{ $value['portfolio_path'] }}">
                                            <img class="img-responsive" src="{{ $value['portfolio_path'] }}" />
                                        </a>
                                        <a class="dropdown-item delete-image" href="javascript:;" id="{{ $value['id'] }}">{{tr('delete_image')}}</a>

                                        {{-- <a title="delete" onclick="return confirm('Are you sure?');" href="{{route('user.elete.portfolio' , array('id' => $value['id']))}}" class="dropdown-item"> {{tr('delete_image')}}</a> --}}
                                    </div>
                                </div>
                            </div>
                            {{-- <div class="col-md-3 col-sm-6 pr-1 pl-1 text-center mt-3">
                <div class="thumbnail">
                    <a href="#" data-toggle="modal" data-target="#imageModal">
                        <img @if (changeMainUrl($value['portfolio_path']))
                            src="{{ changeMainUrl($value['portfolio_path']) }}"
                        @else
                            src="{{ asset('/images/live_stream.jpg') }}"
                        @endif width="265">
                    </a>
                </div>
            </div> --}}

                        @endforeach
                    @else
                        <div class="col-md-12">
                            <div class="alert alert-danger mt-20"><strong>No Photos Uploaded!</strong></div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
        <div class="modal fade" id="portfolioModal" tabindex="-1" role="dialog" aria-labelledby="portfolioModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Image</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <form name="portfolio-form" id="portfolio-form" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 offset-md-3">

                                    <label class="form-label">Add Portfolio</label>
                                    <div class="custom-file mb-3">
                                        <input type="file" class="custom-file-input" id="validatedCustomFile"
                                            name="portfolio[]" id="file-input" multiple accept="image/*" required>
                                        <label class="custom-file-label" for="validatedCustomFile">Choose file...</label>
                                        <div class="invalid-feedback">Example invalid custom file feedback</div>
                                    </div>
                                    <div id="image-preview-container">
                                        <img id="image-preview" src="#" alt="Image Preview"
                                            style="display: none; max-width: 100%;" />
                                    </div>
                                    {{-- <input class="text-center img-port" type="file" name="portfolio[]" id="file-input" multiple accept="image/*" required> --}}

                                    <div class="text-center mt-5 mb-4">
                                        <button type="submit"
                                            class="btn btn-default big-btn min-wid-btn mr-3">Submit</button>
                                        {{-- <button type="reset"
                                            class="btn btn-default big-btn black-btn min-wid-btn">RESET</button> --}}
                                    </div>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" class="img-responsive" />
                    </div>
                </div>
            </div>
        </div>
        <!-- / inner page content -->
    </div>
@endsection
@push('styles')
    <link rel="stylesheet" type="text/css" href="{{ asset('common/plugins/timepicki/css/timepicki.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('frontend/js/moment.min.js') }}"></script>
    <script src="{{ asset('frontend/js/fullcalendar.min.js') }}"></script>
    <script src="{{ asset('common/plugins/timepicki/js/timepicki.js') }}"></script>
    <script>
        jQuery(document).ready(function() {
            document.getElementById('validatedCustomFile').addEventListener('change', function() {
                const fileInput = this;
                const imagePreview = document.getElementById('image-preview');
                const imagePreviewContainer = document.getElementById('image-preview-container');

                if (fileInput.files && fileInput.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        imagePreview.src = e.target.result;
                        imagePreview.style.display = 'block';
                        imagePreviewContainer.style.display = 'block';
                    };

                    reader.readAsDataURL(fileInput.files[0]);
                } else {
                    imagePreview.style.display = 'none';
                    imagePreviewContainer.style.display = 'none';
                }
            });
            jQuery('.thumbnail a').click(function() {
                var imgSrc = $(this).find('img').attr('src');
                jQuery('#modalImage').attr('src', imgSrc);
            });
            jQuery(document).on('submit', '#portfolio-form', function(e) {
                e.preventDefault();
                jQuery.ajax({
                    type: "POST",
                    url: "{{ route('user.addPortfolio') }}",
                    data: new FormData(this),
                    dataType: "JSON",
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: function(resp) {
                        console.log(resp);
                        if (resp.error == false) {
                            toastr.success(resp.message);
                            window.location.reload();
                        } else {
                            toastr.error(resp.message);
                        }
                    }
                });
            });
            $(document).on( 'click', '.delete-image', function(e) {
      e.preventDefault();
      var id = $(this).attr("id");

      swal({
        title: "Sure want to delete image?",
        text: "You will not be able to recover this once deleted!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
      })
              .then((willDelete) => {
                if (willDelete) {
                  $.ajax({
                    url: "{{ url('user/portfolio/delete') }}/"+id,
                    type: 'DELETE',
                    dataType: 'json',
                    success: function( resp )
                    {
                      if(resp.error == false){
                        toastr.success(resp.message).css("width","100%");
                        window.location.reload();
                      }  else {
                        toastr.error(resp.message).css("width","100%");
                      }
                    }
                  });
                }
                else {
                  swal("Cancelled", "Your event is safe :)", "error");
                }
              });
    });
        });
    </script>
@endpush
