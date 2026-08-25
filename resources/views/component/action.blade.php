
<div class="dropdown text-center">

    <i style="font-size: 20px;" class="fa fa-ellipsis-h " data-toggle="dropdown"
       aria-haspopup="true" aria-expanded="false"></i>
   
    <ul class="dropdown-menu  pull-right" aria-labelledby="about-us">
        @if(isset($edit))
        <li>
            <a class="{{ isset($edit_permission) &&  $edit_permission=='1' ? '':'d-none' }}" href="{{ $edit ?? 'javascrip:void(0)' }}">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
            </a>
        </li>
        @endif

        @if(isset($deletedata))
        <li>
            <a class="{{ isset($edit_permission) &&  $edit_permission=='1' ? '':'d-none' }}" href="{{ $deletedata ?? 'javascrip:void(0)' }}">
                <i class="fa fa-trash"></i> &nbsp; <span class="">Delete</span>
            </a>
        </li>
        @endif

        @if(isset($editblank))
        <li>
            <a style="cursor: default;pointer-events: none; opacity: 0.5;" class="dropdown-item f-14" href="{{ $editblank ?? 'javascrip:void(0)' }}">
                <i class="fa fa-edit"></i> &nbsp; <span class="">Edit</span>
            </a>
        </li>
        @endif


        @if(isset($view))
        <li>
            <a class="dropdown-item f-14" href="{{ $view ?? 'javascrip:void(0)' }}">
                <i class="fa fa-eye"></i> &nbsp; <span class="">View</span>
            </a>
        </li>
        @endif
       

        @if(isset($view_front))
        <li>
            <a class="dropdown-item f-14" target="_blank" href="{{ $view_front ?? 'javascrip:void(0)' }}">
                <i class="fa fa-eye"></i> &nbsp; <span class="">Ad Preview</span>
            </a>
        </li>
        @endif

        @if (isset($edit_modal))
        <li>

            <a class="dropdown-item f-14 call-model"
               data-target-modal="{{ $edit_modal->get('target') }}"
               data-id={{ $edit_modal->get('id') }}
                   data-url="{{ $edit_modal->get('action' , 'javaqscrip:void(0)') }}"
               href="{{ $edit_modal->get('action' , 'javaqscrip:void(0)') }}">
                <i class="fa fa-edit "></i> &nbsp; <span class="">Edit</span>
            </a>
        </li>
        @endif


        @if (isset($status_modal))
        <li>
            <a class="dropdown-item f-14 call-model"
               data-target-modal="{{ $status_modal->get('target') }}"
               data-id={{ $status_modal->get('id') }}
                   data-url="{{ $status_modal->get('action' , 'javaqscrip:void(0)') }}"
               href="{{ $status_modal->get('action' , 'javaqscrip:void(0)') }}">
                <i class="fa fa-edit "></i> &nbsp; <span class="">Change Status</span>
            </a>
        </li>
        @endif
        @if (isset($status_view_modal))
        <li>
            <a class="dropdown-item f-14 call-model"
               data-target-modal="{{ $status_view_modal->get('target') }}"
               data-id={{ $status_view_modal->get('id') }}
                   data-url="{{ $status_view_modal->get('action' , 'javaqscrip:void(0)') }}"
               href="{{ $status_view_modal->get('action' , 'javaqscrip:void(0)') }}">
                <i class="far fa-eye "></i> &nbsp; <span class="">View Remark</span>
            </a>
        </li>
        @endif


        @if (isset($delete))
        <li>
            <a class="dropdown-item f-14 delete-confrim"
               data-id={{ $delete->get('id') }}  href="{{ $delete->get('action' , 'javaqscrip:void(0)') }}">
                <i class="fa fa-trash-alt"></i> &nbsp; <span class="">Delete</span>
            </a>
        </li>
        @endif
         @if(isset($marksold))
         <li>
            <a class="dropdown-item f-14"  onclick="return confirm('Are you sure you want to mark as sold?');" href="{{ $marksold ?? 'javascrip:void(0)' }}">
                <i class="fa fa-check-circle"></i> &nbsp; <span class="">Mark as Sold</span>
            </a>
         </li>
        @endif
        @if(isset($markblank))
        <li>
            <a  style=" cursor: default;pointer-events: none; opacity: 0.5;"  class="dropdown-item f-14"  onclick="return confirm('Are you sure you want to mark as sold?');" href="{{ $markblank ?? 'javascrip:void(0)' }}">
                <i class="fa fa-check-circle"></i> &nbsp; <span class="">Mark as Sold</span>
            </a>
        </li>
        @endif

        @if (isset($view_modal))
        <li>
            <a class="dropdown-item f-14 call-model"
               data-target-modal="{{ $view_modal->get('target') }}"
               data-id={{ $view_modal->get('id') }}
                   data-url="{{ $view_modal->get('action' , 'javaqscrip:void(0)') }}"
               href="{{ $view_modal->get('action' , 'javaqscrip:void(0)') }}">
                <i class="fa fa-eye"></i> &nbsp; <span class="">View</span>
            </a>
        </li>
        @endif
    </ul>
    </div>




   