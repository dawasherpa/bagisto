@props([
    'name'     => '',
    'value'    => 1,
    'minValue' => 1,
])

<v-quantity-changer
    {{ $attributes->merge(['class' => 'flex items-center border border-navyBlue']) }}
    name="{{ $name }}"
    value="{{ $value }}"
    min-value="{{ $minValue }}"
>
</v-quantity-changer>

@pushOnce('scripts')
    <script
        type="text/x-template"
        id="v-quantity-changer-template"
    >
        <div>
            <span 
                class="icon-minus cursor-pointer text-2xl"
                role="button"
                tabindex="0"
                aria-label="@lang('shop::app.components.quantity-changer.decrease-quantity')"
                @click="decrease"
            >
            </span>

            <input
                class="w-10 select-none border-0 p-0 text-center text-sm font-medium"
                :value="quantity"
                @input="updateQuantity"
            >
            
            <span
                class="icon-plus cursor-pointer text-2xl"
                role="button"
                tabindex="0"
                aria-label="@lang('shop::app.components.quantity-changer.increase-quantity')"
                @click="increase"
            >
            </span>

            <v-field
                type="hidden"
                :name="name"
                v-model="quantity"
            ></v-field>
        </div>
    </script>

    <script type="module">
        app.component("v-quantity-changer", {
            template: '#v-quantity-changer-template',

            props:['name', 'value', 'minValue'],

            data() {
                return  {
                    quantity: this.value,
                }
            },

            watch: {
                value() {
                    this.quantity = this.value;
                },
            },

            methods: {
                increase() {
                    this.quantity = parseInt(this.quantity, 10) + 1;

                    this.$emit('change', this.quantity);
                },

                decrease() {
                    if (this.quantity > this.minValue) {
                        this.quantity = parseInt(this.quantity, 10) - 1;

                        this.$emit('change', this.quantity);
                    }
                },

                updateQuantity(event) {
                    let value = parseInt(event.target.value, 10);

                    if (
                        ! value
                        || value < this.minValue
                    ) {
                        event.target.value = this.quantity;

                        return;
                    }

                    this.quantity = value;

                    this.$emit('change', this.quantity);
                },
            }
        });
    </script>
@endpushOnce
