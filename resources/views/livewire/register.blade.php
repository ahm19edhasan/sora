<div>
    <div class="modal-dialog">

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



                        <input type="text" class="form-control" id="name" name="name" :value="old('name')" style="background-color: #F6F6F6;border-radius: 10px;margin-top: -10px" placeholder="الاسم">

                        <br>

                        <input id="email" name="email" type="email" class="form-control" style="background-color: #F6F6F6;border-radius: 10px" placeholder="البريد الالكتروني">

                        <br>


                        <input id="phone_number" name="phone_number" type="integer" class="form-control" style="background-color: #F6F6F6;border-radius: 10px" placeholder="رقم الجوال">
                        <br>

                        <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" style="background-color: #F6F6F6;border-radius: 10px;margin-top: -10px" placeholder="كلمة المرور">

                        <br>


                        <input id="password_confirmation" type="password" class="form-control" style="background-color: #F6F6F6;border-radius: 10px;margin-top: -10px" name="password_confirmation" required placeholder="أعادة كلمة المرور">

                        <br>

                        <input type="checkbox" class="form-check-input d-flex flex-row-start">

                        <span style="font-weight: 200; font-size: 11px;text-align: right;margin-right: 13px;">انشاء حساب جديد يعني
                            انك <span style="color: green;text-align: left;">
                                توافق على سياسات الخددمه الخاصه بالموقع</span>
                        </span>

                        <br>

                        <input type="submit" value="انشاء حساب جديد" class="btn btn-success mx-auto w-100 mt-4" style="border-radius: 10px;">

                    </form>

                </div>

            </div>
        </div>
    </div>
</div>