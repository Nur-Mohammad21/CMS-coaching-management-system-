<tr>
    <form action="{{ route('admin.slider.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <th>
            @include('backend.admin.components.form_element.input',['type'=>'number','min'=>1,'name'=>'serial','placeholder'=>'Serial Number'])
        </th>
        <th>
            @include('backend.admin.components.form_element.input',['type'=>'file','name'=>'image','placeholder'=>'Slider Image'])
        </th>
        <th>
            @include('backend.admin.components.form_element.input',['type'=>'url','name'=>'link','placeholder'=>'Link'])
        </th>
        <th>
            <button type="submit" class="btn btn-success btn-sm"><i class="mdi mdi-check-bold"></i></button>
        </th>
    </form>
</tr>
