@props([
    'name' => 'guest_card_number',
    'digits' => 3,
])

<div class="space-y-3" x-data="otpInputComponent()">
    <!-- Hidden Input for Form Submission -->
    <input type="hidden" name="{{ $name }}" :value="combinedValue" required>

    <!-- OTP Digit Input Boxes -->
    <div class="flex items-center justify-center space-x-3 sm:space-x-4">
        <template x-for="(digit, index) in digits" :key="index">
            <input type="text"
                   x-ref="`digit_${index}`"
                   x-model="digits[index]"
                   @input="handleInput(index, $event)"
                   @keydown="handleKeydown(index, $event)"
                   @paste="handlePaste($event)"
                   inputmode="numeric"
                   pattern="[0-9]*"
                   maxlength="1"
                   :class="otpError ? 'border-rose-400 bg-rose-50/50 text-rose-900 focus:ring-rose-400' : 'border-slate-300 bg-white text-slate-900 focus:ring-pln-blue focus:border-pln-blue'"
                   class="w-12 h-14 sm:w-14 sm:h-16 text-center text-xl sm:text-2xl font-bold border rounded-2xl shadow-xs focus:ring-2 focus:bg-white focus:outline-none transition-all duration-200">
        </template>
    </div>

    <!-- Error Message Feedback -->
    @error($name)
        <p class="text-xs text-rose-500 font-semibold mt-2 flex items-center justify-center space-x-1">
            <span>⚠️ {{ $message }}</span>
        </p>
    @enderror

    <div x-show="otpError" class="text-xs text-rose-500 font-semibold mt-2 flex items-center justify-center space-x-1" style="display: none;">
        <span>⚠️</span>
        <span x-text="otpError"></span>
    </div>
</div>

<script>
    function otpInputComponent() {
        return {
            digits: ['', '', ''],
            get combinedValue() {
                return this.digits.join('');
            },
            handleInput(index, event) {
                const val = event.target.value.replace(/[^0-9]/g, '');
                this.digits[index] = val;
                
                if (val && index < 2) {
                    const nextRef = `digit_${index + 1}`;
                    this.$nextTick(() => {
                        this.$refs[nextRef]?.focus();
                    });
                }
            },
            handleKeydown(index, event) {
                if (event.key === 'Backspace' && !this.digits[index] && index > 0) {
                    const prevRef = `digit_${index - 1}`;
                    this.$nextTick(() => {
                        this.$refs[prevRef]?.focus();
                    });
                }
            },
            handlePaste(event) {
                event.preventDefault();
                const pasted = (event.clipboardData || window.clipboardData).getData('text').replace(/[^0-9]/g, '').slice(0, 3);
                for (let i = 0; i < pasted.length; i++) {
                    this.digits[i] = pasted[i];
                }
                const lastIdx = Math.min(pasted.length, 2);
                this.$nextTick(() => {
                    this.$refs[`digit_${lastIdx}`]?.focus();
                });
            }
        }
    }
</script>
