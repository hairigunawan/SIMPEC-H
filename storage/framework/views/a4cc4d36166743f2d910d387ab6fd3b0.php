<?php $__env->startSection('title', 'Daftar Petani — SIMPEC-H'); ?>

<?php $__env->startSection('content'); ?>
    <section class="min-h-screen bg-paper px-5 pb-16 pt-28 sm:px-8 sm:pt-32">
        <?php if (isset($component)) { $__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.panel','data' => ['title' => 'Buat akun SIMPEC-H','description' => 'Isi data dengan benar. Kami akan mengirim kode verifikasi ke WhatsApp Anda.','width' => 'max-w-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.panel'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Buat akun SIMPEC-H','description' => 'Isi data dengan benar. Kami akan mengirim kode verifikasi ke WhatsApp Anda.','width' => 'max-w-2xl']); ?>
            <?php if (isset($component)) { $__componentOriginal26e94262b7a35104ec5e89bdc0428d3d = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.validation-errors','data' => ['heading' => 'Periksa kembali data pendaftaran:']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.validation-errors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['heading' => 'Periksa kembali data pendaftaran:']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d)): ?>
<?php $attributes = $__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d; ?>
<?php unset($__attributesOriginal26e94262b7a35104ec5e89bdc0428d3d); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal26e94262b7a35104ec5e89bdc0428d3d)): ?>
<?php $component = $__componentOriginal26e94262b7a35104ec5e89bdc0428d3d; ?>
<?php unset($__componentOriginal26e94262b7a35104ec5e89bdc0428d3d); ?>
<?php endif; ?>

            <?php if (isset($component)) { $__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.form','data' => ['action' => ''.e(route('register.store')).'','class' => 'mt-8 grid gap-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => ''.e(route('register.store')).'','class' => 'mt-8 grid gap-5']); ?>
                <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Nama lengkap','name' => 'nama_lengkap','value' => old('nama_lengkap'),'autocomplete' => 'name','maxlength' => '255','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nama lengkap','name' => 'nama_lengkap','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('nama_lengkap')),'autocomplete' => 'name','maxlength' => '255','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'NIK','name' => 'nik','value' => old('nik'),'inputmode' => 'numeric','autocomplete' => 'off','maxlength' => '16','minlength' => '16','pattern' => '[0-9]{16}','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'NIK','name' => 'nik','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('nik')),'inputmode' => 'numeric','autocomplete' => 'off','maxlength' => '16','minlength' => '16','pattern' => '[0-9]{16}','required' => true]); ?>
                    Masukkan tepat 16 digit.
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Nomor WhatsApp','name' => 'no_hp','type' => 'tel','value' => old('no_hp', $phone),'autocomplete' => 'tel','inputmode' => 'tel','maxlength' => '20','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Nomor WhatsApp','name' => 'no_hp','type' => 'tel','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('no_hp', $phone)),'autocomplete' => 'tel','inputmode' => 'tel','maxlength' => '20','required' => true]); ?>
                    Contoh: 081234567890. Nomor akan disimpan dengan kode negara Indonesia.
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginalc001c4982a68fa768a60937a0bec7f13 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc001c4982a68fa768a60937a0bec7f13 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.select-field','data' => ['label' => 'Desa','name' => 'desa','options' => $villages,'selected' => old('desa'),'placeholder' => 'Pilih desa','required' => true,'dataDesaSelect' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.select-field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Desa','name' => 'desa','options' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($villages),'selected' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('desa')),'placeholder' => 'Pilih desa','required' => true,'data-desa-select' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc001c4982a68fa768a60937a0bec7f13)): ?>
<?php $attributes = $__attributesOriginalc001c4982a68fa768a60937a0bec7f13; ?>
<?php unset($__attributesOriginalc001c4982a68fa768a60937a0bec7f13); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc001c4982a68fa768a60937a0bec7f13)): ?>
<?php $component = $__componentOriginalc001c4982a68fa768a60937a0bec7f13; ?>
<?php unset($__componentOriginalc001c4982a68fa768a60937a0bec7f13); ?>
<?php endif; ?>

                <label data-auth-field for="alamat" class="block">
                    <span class="mb-2 block text-sm font-medium text-ink">Alamat / dusun <span class="font-normal text-muted">(opsional)</span></span>
                    <textarea id="alamat" name="alamat" aria-describedby="alamat-hint<?php echo e($errors->has('alamat') ? ' auth-error-alamat' : ''); ?>" <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> aria-invalid="true" <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> rows="2" maxlength="255" placeholder="Contoh: Dusun Mawar RT 2" class="min-h-12 w-full rounded-xl border px-4 py-3 text-sm text-ink"><?php echo e(old('alamat')); ?></textarea>
                    <span id="alamat-hint" class="mt-2 block text-xs text-muted">Nama dusun, RT/RW, atau patokan lokasi lahan.</span>
                </label>

                <div class="grid gap-5 sm:grid-cols-2">
                    <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Latitude','name' => 'lintang','type' => 'number','step' => 'any','value' => old('lintang'),'placeholder' => 'Otomatis dari desa','readonly' => true,'dataDesaLintang' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Latitude','name' => 'lintang','type' => 'number','step' => 'any','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('lintang')),'placeholder' => 'Otomatis dari desa','readonly' => true,'data-desa-lintang' => true]); ?>
                        Terisi otomatis sesuai desa yang dipilih.
                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Longitude','name' => 'bujur','type' => 'number','step' => 'any','value' => old('bujur'),'placeholder' => 'Otomatis dari desa','readonly' => true,'dataDesaBujur' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Longitude','name' => 'bujur','type' => 'number','step' => 'any','value' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('bujur')),'placeholder' => 'Otomatis dari desa','readonly' => true,'data-desa-bujur' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
                </div>

                <script type="application/json" data-desa-coordinates><?php echo json_encode(config('farmer.village_coordinates'), 15, 512) ?></script>

                <div class="grid gap-5 sm:grid-cols-2">
                    <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Password','name' => 'password','type' => 'password','autocomplete' => 'new-password','minlength' => '8','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Password','name' => 'password','type' => 'password','autocomplete' => 'new-password','minlength' => '8','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.field','data' => ['label' => 'Konfirmasi password','name' => 'password_confirmation','type' => 'password','autocomplete' => 'new-password','minlength' => '8','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.field'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['label' => 'Konfirmasi password','name' => 'password_confirmation','type' => 'password','autocomplete' => 'new-password','minlength' => '8','required' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $attributes = $__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__attributesOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084)): ?>
<?php $component = $__componentOriginalf40c869cfe85fb48932f2f2fcdacc084; ?>
<?php unset($__componentOriginalf40c869cfe85fb48932f2f2fcdacc084); ?>
<?php endif; ?>
                </div>
                <p data-auth-hint class="-mt-3 text-xs text-muted">Minimal 8 karakter dan harus mengandung huruf serta angka.</p>

                <?php if (isset($component)) { $__componentOriginalf80a471c6a23725f9458ea60861da062 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf80a471c6a23725f9458ea60861da062 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.checkbox','data' => ['name' => 'otp_consent','checked' => old('otp_consent'),'alignment' => 'start','required' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.checkbox'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'otp_consent','checked' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(old('otp_consent')),'alignment' => 'start','required' => true]); ?>
                    Saya setuju menerima kode verifikasi dan informasi terkait pendaftaran melalui WhatsApp ke nomor di atas.
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf80a471c6a23725f9458ea60861da062)): ?>
<?php $attributes = $__attributesOriginalf80a471c6a23725f9458ea60861da062; ?>
<?php unset($__attributesOriginalf80a471c6a23725f9458ea60861da062); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf80a471c6a23725f9458ea60861da062)): ?>
<?php $component = $__componentOriginalf80a471c6a23725f9458ea60861da062; ?>
<?php unset($__componentOriginalf80a471c6a23725f9458ea60861da062); ?>
<?php endif; ?>

                <?php if (isset($component)) { $__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.auth.submit-button','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('auth.submit-button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>Kirim kode verifikasi <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb)): ?>
<?php $attributes = $__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb; ?>
<?php unset($__attributesOriginal15a15053a35cef5a0af1d2ea8afb55eb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb)): ?>
<?php $component = $__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb; ?>
<?php unset($__componentOriginal15a15053a35cef5a0af1d2ea8afb55eb); ?>
<?php endif; ?>
             <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288)): ?>
<?php $attributes = $__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288; ?>
<?php unset($__attributesOriginal9c3c091e1f0603f2c0c6438f8b75e288); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288)): ?>
<?php $component = $__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288; ?>
<?php unset($__componentOriginal9c3c091e1f0603f2c0c6438f8b75e288); ?>
<?php endif; ?>
            <p class="mt-5 text-center text-sm text-body"><a data-auth-links href="<?php echo e(route('login')); ?>" class="font-semibold text-forest">Kembali ke login</a></p>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba)): ?>
<?php $attributes = $__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba; ?>
<?php unset($__attributesOriginal5d2e27cb63a45f788ac37df5ea9fb3ba); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba)): ?>
<?php $component = $__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba; ?>
<?php unset($__componentOriginal5d2e27cb63a45f788ac37df5ea9fb3ba); ?>
<?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Win 11\SIMPEC-H\resources\views/auth/farmer-register.blade.php ENDPATH**/ ?>