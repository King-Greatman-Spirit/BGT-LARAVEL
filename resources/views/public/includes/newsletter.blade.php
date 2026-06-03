<div class="modal" id="newsletter" tabindex="-1" role="dialog" style="top: 15%;">
  <div class="modal-dialog" >
    <div class="modal-content">
      <div class="modal-header" style="background: #fc0;">
        <h4 class="modal-title">Join Our Newsletter </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="margin-top: -25px;">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="smart-forms bmargin">
          <h3>Subscribe to get latest content by email</h3>
          <h5>Get 10% Off first Purchase</h5>

          <form method="POST" action="{{ route('subscribe') }}">
            @csrf
            <div>
              <div class="section">
                <label for="full_name" class="field prepend-icon">
                  {{ $form['full_name'] ?? '' }}
                  <span class="field-icon"><i class="fa fa-user"></i></span> </label>
                  @if($errors->has('full_name'))
                    <small class="text-danger">{{ $errors->first('full_name') }}</small>
                  @endif
              </div>

              <div class="section">
                <label for="email" class="field prepend-icon">
                  {{ $form['email'] ?? '' }}
                  <span class="field-icon"><i class="fa fa-envelope"></i></span> </label>
                  @if($errors->has('email'))
                    <small class="text-danger">{{ $errors->first('email') }}</small>
                  @endif
              </div>

              <div class="section colm colm6">
                <label class="field prepend-icon">
                  {{ $form['phone_number'] ?? '' }}
                  <span class="field-icon"><i class="fa fa-phone"></i></span> </label>
              </div>
            <div class="modal-footer">
              <button type="submit" class="button btn-primary orange-2">Submit</button>
              <button type="reset" class="button" data-dismiss="modal"> Cancel </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
