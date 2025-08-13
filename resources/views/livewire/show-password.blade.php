
    <div class="position-relative d-flex align-items-center mt-4 mt-md-5">



        @if($show)

            <i class="fa-solid fa-unlock-keyhole position-absolute ms-3 fs-2 text-dark"></i>

            <input class="form-control py-3  fs-3 border-3 border-black input-text-p rounded-pill  py-md-4" placeholder="password"
                   type="text" id="password" name="data[attributes][password]"

                   value="{{ old('data.attributes.password') }}"
            >


            <button wire:click.prevent="passwordDisplay" class="fs-2 me-4 position-absolute  end-0  border-0 bg-transparent">
                <i class="fa-solid fa-eye-slash "></i>
            </button>

        @else

            <i class="fa-solid fa-unlock-keyhole position-absolute ms-3 fs-2 text-dark"></i>

            <input class="form-control py-3  fs-3 border-3 border-black input-text-p rounded-pill py-md-4" placeholder="password"
                   type="password" id="password" name="data[attributes][password]"

                   value="{{ old('data.attributes.password') }}"
            >


          <div class="position-relative d-flex  align-items-center">
              <button wire:click.prevent="passwordDisplay" class="fs-2 me-4 position-absolute  end-0  border-0 bg-transparent ">
                  <i class="fa-solid fa-eye "></i>
              </button>
          </div>


        @endif






        @error('data.attributes.password')

        <div class="ms-3 border-0 rounded text-center fs-4">
            <p class="text-warning">{{$message}}</p>
        </div>
        @enderror
    </div>

