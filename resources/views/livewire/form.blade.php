<div>
    <div class="modal-dialog">

        <div>
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Validation Errors -->
            <x-auth-validation-errors class="mb-4" :errors="$errors" style="color: white; padding-left: 50px; margin-top: 100px; background-color: #871010BA; padding: 9px 39px; z-index: 2; position: relative; width: 430px; margin-right: 40px;" />
        </div>

        <div class="modal-content w-75 mx-auto mt-5" style="border-radius: 10px;">

            <div class="modal-header text-center">
                <h4 class="modal-title text-center w-100 font-weight-bold mt-3">انشاء حساب جديد</h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="close"><i class="fa fa-times" aria-hidden="true"></i></button>
            </div>
            <div class="modal-body mx-auto w-75">

                <div class="" style="font-weight: 200;font-size: 12px;text-align: right;">
                    <p>ألديك حساب بالفعل ?<a href="#" data-toggle='modal' data-target="#loginPage" data-dismiss="modal" style="color: green">تسجيل الدخول</a></p>
                </div>

                <div class="md-form mb-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf



                        <input type="text" class="form-control" id="name" name="name" :value="old('name')" style="background-color: #F6F6F6;border-radius: 10px;margin-top: -10px" placeholder="الاسم" wire:model="name">

                        <br>

                        <input id="email" name="email" type="email" class="form-control" style="background-color: #F6F6F6;border-radius: 10px" placeholder="البريد الالكتروني" wire:model="email">

                        <br>


                        <input id="phone_number" name="phone_number" type="integer" class="form-control" style="background-color: #F6F6F6;border-radius: 10px" placeholder="رقم الجوال" wire:model="phone">
                        <br>

                        <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" style="background-color: #F6F6F6;border-radius: 10px;margin-top: -10px" placeholder="كلمة المرور" wire:model="password">

                        <br>


                        <input id="password_confirmation" type="password" class="form-control" style="background-color: #F6F6F6;border-radius: 10px;margin-top: -10px" name="password_confirmation" required placeholder="أعادة كلمة المرور" wire:model="re_password">

                        <br>

                        <input type="checkbox" class="form-check-input d-flex flex-row-start">

                        <span style="font-weight: 200; font-size: 11px;text-align: right;margin-right: 13px;">انشاء حساب جديد يعني
                            انك <span style="color: green;text-align: left;">
                                توافق على سياسات الخددمه الخاصه بالموقع</span>
                        </span>

                        <br>

                        <input type="submit" wire:click.prevent="register" value="انشاء حساب جديد" class="btn btn-success mx-auto w-100 mt-4" style="border-radius: 10px;">

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>