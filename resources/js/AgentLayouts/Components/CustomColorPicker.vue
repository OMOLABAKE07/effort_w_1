<template>
  <div>
    <b-row>
      <b-col md="4">
        <div class="theme-settings__options-wrapper">
          <div class="p-3">
            <ul class="list-group">
              <li class="list-group-item">
                <h6 class="pb-2">Choose Header Color Scheme</h6>
                <div
                  class="btn btn-sm btn-light"
                  :class="user ? (user.headcolor == 'null' ? 'CustomblackBorder' : '') : ''"
                  :ref="'head'+defaultColor"
                  @click="colorChange('null', defaultColor, 'head')"
                >Default</div>
                <div class="theme-settings-swatches">
                  <div>
                    <div
                      v-for="(color, index) in colors"
                      :key="color"
                      @click="colorChange(color, index, 'head')"
                      :class="user ? (color == user.headcolor ? 'CustomblackBorder' +' '+color : color) : color"
                      :ref="'head'+index"
                      class="swatch-holder swatch-holder-md"
                    ></div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </b-col>
      <b-col md="4">
        <div class="theme-settings__options-wrapper">
          <div class="p-3">
            <ul class="list-group">
              <li class="list-group-item">
                <h6 class="pb-2">Choose Sidebar Color Scheme</h6>
                <div
                  class="btn btn-sm btn-light"
                  :class="user ? (user.sidecolor == 'null' ? 'CustomblackBorder' : '') : ''"
                  :ref="'side'+defaultColor"
                  @click="colorChange('null', defaultColor, 'side')"
                >Default</div>
                <div class="theme-settings-swatches">
                  <div>
                    <div
                      v-for="(color, index) in colors"
                      :key="color"
                      @click="colorChange(color, index, 'side')"
                      :class="user ? (color == user.sidecolor ? 'CustomblackBorder' +' '+color : color) : color"
                      :ref="'side'+index"
                      class="swatch-holder swatch-holder-md"
                    ></div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </b-col>
      <b-col md="4">
        <div class="theme-settings__options-wrapper">
          <div class="p-3">
            <ul class="list-group">
              <li class="list-group-item">
                <h6 class="pb-2">Choose Body Color Scheme</h6>
                <div
                  class="btn btn-sm btn-light"
                  :class="user ? (user.bodycolor == 'null' ? 'CustomblackBorder' : '') : ''"
                  :ref="'body'+defaultColor"
                  @click="colorChange('null', defaultColor, 'body')"
                >Default</div>
                <div class="theme-settings-swatches">
                  <div>
                    <div
                      v-for="(color, index) in colors"
                      :key="color"
                      @click="colorChange(color, index, 'body')"
                      :class="user ? (color == user.bodycolor ? 'CustomblackBorder' +' '+color : color) : color"
                      :ref="'body'+ index"
                      class="swatch-holder swatch-holder-md"
                    ></div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </b-col>
      <!-- <b-col md="6">
          <div class="theme-settings__options-wrapper">
            <div class="p-3">
              <div id="agentcolor" :class="bodycolor == 'default' ? 'bg-heavy-rain' : bodycolor">
                <div id="sidecolor" :class="sidecolor == 'default' ? 'bg-heavy-rain' : sidecolor"></div>
                <div id="headcolor" :class="headcolor == 'default' ? 'bg-heavy-rain' : headcolor"></div>
              </div>
            </div>
          </div>

      </b-col>-->
    </b-row>
  </div>
</template>

<script>
export default {
  components: {},

  data() {
    return {
      selectedColor: " ", //CustomblackBorder
      bodycolor: "default",
      headcolor: "default",
      sidecolor: "default",
      defaultColor: null,

      colors: [
        "bg-primary text-lighter",
        "bg-secondary text-lighter",
        "bg-success text-lighter",
        "bg-info text-lighter",
        "bg-warning text-darker",
        "bg-danger text-lighter",
        "bg-light text-darker",
        "bg-dark text-lighter",
        "bg-focus text-lighter",
        "bg-alternate text-lighter",

        "bg-vicious-stance text-lighter",
        "bg-midnight-bloom text-lighter",
        "bg-night-sky text-lighter",
        "bg-slick-carbon text-lighter",
        "bg-asteroid text-lighter",
        "bg-royal text-lighter",
        "bg-warm-flame text-darker",
        "bg-night-fade text-darker",
        "bg-sunny-morning text-darker",
        "bg-tempting-azure text-darker",
        "bg-amy-crisp text-darker",
        "bg-heavy-rain text-darker",
        "bg-mean-fruit text-darker",
        "bg-malibu-beach text-darker",
        "bg-deep-blue text-darker",
        "bg-ripe-malin text-lighter",
        "bg-arielle-smile text-lighter",
        "bg-plum-plate text-lighter",
        "bg-happy-fisher text-darker",
        "bg-happy-itmeo text-darker",
        "bg-mixed-hopes text-lighter",
        "bg-strong-bliss text-lighter",
        "bg-grow-early text-lighter",
        "bg-love-kiss text-lighter",
        "bg-premium-dark text-lighter",
        "bg-happy-green text-lighter",
      ],
    };
  },

  /////component props to be decleared by the parent component
  props: {
    user: Object,
  },

  methods: {
    ////////function to get selected colour
    colorChange(color, index, type) {
      ///////remove add selection signal
      for (let i = 0; i < this.colors.length; i++) {
        this.$refs[type + i][0].classList.remove("CustomblackBorder");

        //////remove default selection
        this.$refs[type + this.defaultColor].classList.remove(
          "CustomblackBorder"
        );
      }

      /////////check if its the default is seleted
      if (index == this.defaultColor) {
        ///////add selection signal
        this.$refs[type + index].classList.add("CustomblackBorder");
      } else {
        ///////add selection signal
        this.$refs[type + index][0].classList.add("CustomblackBorder");
      }

      ///////push the selected color to an event (to be recieved by the parent component)
      if (type == "head") {
        this.$emit("selectedTenantColorHead", color);
        this.headcolor = color;
      }
      if (type == "side") {
        this.$emit("selectedTenantColorSide", color);
        this.sidecolor = color;
      }
      if (type == "body") {
        this.$emit("selectedTenantColorBody", color);
        this.bodycolor = color;
      }
    },
    getPreColor() {
      if (this.user) {
        this.$emit("selectedTenantColorHead", this.user.headcolor);
        this.$emit("selectedTenantColorSide", this.user.sidecolor);
        this.$emit("selectedTenantColorBody", this.user.bodycolor);
        this.defaultColor = this.colors.length + 1;
      }
    },
  },
  mounted: function () {
    this.getPreColor();
  },
};
</script>
