var DNETOR_MAP_BOX = DNETOR_MAP_BOX || {};
(function ($) {
  "use strict";
  DNETOR_MAP_BOX = {
    options: {
      locations: [],
      zoom: 12,
      minZoom: 0,
      skin: "skin1",
      gestureHandling: "cooperative", // "greedy",
      draggable: true,
      scrollwheel: true,
      navigationControl: true,
      mapTypeControl: false,
      streetViewControl: false,
    },
    skins: [],
    getSkin: function (skin) {
      return DNETOR_MAP_BOX.skins[skin]
        ? DNETOR_MAP_BOX.skins[skin]
        : DNETOR_MAP_BOX.skins.skin1;
    },
    addListener: function (el, e, t) {
      el.on(e, function (e) {
        t(e);
      });
    },
  };

  DNETOR_MAP_BOX.skins = {
    skin1: "mapbox://styles/mapbox/streets-v10",
    skin2: "mapbox://styles/mapbox/outdoors-v10",
    skin3: "mapbox://styles/mapbox/light-v9",
    skin4: "mapbox://styles/mapbox/dark-v9",
    skin6: "mapbox://styles/mapbox/satellite-streets-v10",
    skin7: "mapbox://styles/mapbox/navigation-preview-day-v4",
    skin8: "mapbox://styles/mapbox/navigation-preview-night-v4",
    skin9: "mapbox://styles/mapbox/navigation-guidance-day-v4",
    skin10: "mapbox://styles/mapbox/navigation-guidance-night-v4",
    skin12: "",
  };

  DNETOR_MAP_BOX.LatLng = function (latitude, longitude) {
    this.init(latitude, longitude);
  };

  DNETOR_MAP_BOX.LatLng.prototype.init = function (latitude, longitude) {
    this.latitude = latitude;
    this.longitude = longitude;
    this.latlng = new mapboxgl.LngLat(longitude, latitude);
  };

  DNETOR_MAP_BOX.LatLng.prototype.getLatitude = function () {
    return this.latlng.lat;
  };

  DNETOR_MAP_BOX.LatLng.prototype.getLongitude = function () {
    return this.latlng.lng;
  };

  DNETOR_MAP_BOX.LatLng.prototype.toGeocoderFormat = function () {
    return [this.getLongitude(), this.getLatitude()].join(",");
  };

  DNETOR_MAP_BOX.LatLng.prototype.getSourceObject = function () {
    return this.latlng;
  };

  DNETOR_MAP_BOX.LatLngBounds = function (southwest, northeast) {
    this.init(southwest, northeast);
  };

  DNETOR_MAP_BOX.LatLngBounds.prototype.init = function (southwest, northeast) {
    this.southwest = southwest;
    this.northeast = northeast;
    this.bounds = new mapboxgl.LngLatBounds(southwest, northeast);
  };

  DNETOR_MAP_BOX.LatLngBounds.prototype.extend = function (e) {
    this.bounds.extend(e.getSourceObject());
  };

  DNETOR_MAP_BOX.LatLngBounds.prototype.getSourceObject = function () {
    return this.bounds;
  };

  DNETOR_MAP_BOX.Marker = function (e) {
    this.options = $.extend(
      true,
      {
        position: false,
        map: false,
        popup: false,
        animation: false, // 'Drop' | 'Bounce' | 'Wobble'
        draggable: false,
        marker_image: "",
      },
      e
    );
    this.init(e);
  };

  DNETOR_MAP_BOX.Marker.prototype.init = function () {
    var marker_height = 70;
    if (this.options.marker_image !== "") {
      var el = document.createElement("div");
      el.className = "gel-map-box-marker-container";
      $(el).append(this.options.marker_image);
      this.marker = new mapboxgl.Marker({
        element: el,
        draggable: this.options.draggable,
      });
      var $image = $(el).find("img");
      marker_height = $image.attr("height");
    } else {
      this.marker = new mapboxgl.Marker({
        draggable: this.options.draggable,
      });
    }

    if (this.options.position) {
      this.setPosition(this.options.position);
    }

    if (this.options.map) {
      this.setMap(this.options.map);
    }

    if (this.options.popup) {
      var popup = new mapboxgl.Popup({
        offset: [0, -(marker_height / 2)],
      }).setHTML(this.options.popup);
      this.marker.setPopup(popup);
    }
  };

  DNETOR_MAP_BOX.Marker.prototype.getPosition = function () {
    return this.options.position;
  };

  DNETOR_MAP_BOX.Marker.prototype.setPosition = function (e) {
    this.marker.setLngLat(e.getSourceObject());
    return this;
  };

  DNETOR_MAP_BOX.Marker.prototype.setMap = function (e) {
    this.marker.addTo(e.getSourceObject());
    return this;
  };

  DNETOR_MAP_BOX.Marker.prototype.remove = function () {
    if (this.options.popup) {
      this.options.popup.remove();
    }
    this.marker.remove();
    return this;
  };

  DNETOR_MAP_BOX.Marker.prototype.getSourceObject = function () {
    return this.marker;
  };

  DNETOR_MAP_BOX.MAP = function (element) {
    this.$element = $(element);
    this.element = element;
    this.init();
  };

  DNETOR_MAP_BOX.MAP.prototype.init = function () {
    this.options = $.extend(
      {},
      DNETOR_MAP_BOX.options,
      this.$element.data("options")
    );
    this.markers = [];
    this.bounds = new DNETOR_MAP_BOX.LatLngBounds();
    this.events = {
      zoom_changed: "zoomstart",
      bounds_changed: "moveend",
    };
    this.map = new mapboxgl.Map({
      container: this.options.container ? this.options.container : this.element,
      zoom: parseInt(this.options.zoom, 10),
      minZoom: this.options.minZoom,
      interactive: this.options.draggable,
      style: DNETOR_MAP_BOX.getSkin(this.options.skin),
      scrollZoom: this.options.scrollwheel,
    });

    if (this.options.navigationControl) {
      this.map.addControl(
        new mapboxgl.NavigationControl({
          showCompass: false,
        })
      );
      this.map.addControl(new mapboxgl.FullscreenControl());
    }

    this.setCenter(new DNETOR_MAP_BOX.LatLng(0, 0));
    this.maybeAddMarkers();
  };

  DNETOR_MAP_BOX.MAP.prototype.setZoom = function (e) {
    this.map.setZoom(e);
  };

  DNETOR_MAP_BOX.MAP.prototype.resetZoom = function (e) {
    this.setZoom(this.options.zoom);
  };

  DNETOR_MAP_BOX.MAP.prototype.getZoom = function () {
    return Math.floor(this.map.getZoom());
  };

  DNETOR_MAP_BOX.MAP.prototype.setCenter = function (e) {
    this.map.setCenter(e.getSourceObject());
  };

  DNETOR_MAP_BOX.MAP.prototype.getSourceObject = function () {
    return this.map;
  };

  DNETOR_MAP_BOX.MAP.prototype.fitBounds = function (e) {
    if (!e.getSourceObject().isEmpty()) {
      this.map.fitBounds(e.getSourceObject(), {
        padding: 85,
        animate: !1,
      });
    }
  };

  DNETOR_MAP_BOX.MAP.prototype.getBounds = function () {
    return this.map.getBounds();
  };

  DNETOR_MAP_BOX.MAP.prototype.getSourceObject = function () {
    return this.map;
  };

  DNETOR_MAP_BOX.MAP.prototype.addListener = function (e, t) {
    this.map.on(this.getSourceEvent(e), function (e) {
      t(e);
    });
  };

  DNETOR_MAP_BOX.MAP.prototype.getSourceEvent = function (e) {
    return void 0 !== this.events[e] ? this.events[e] : e;
  };

  DNETOR_MAP_BOX.MAP.prototype.trigger = function (e) {
    this.map.fire(this.getSourceEvent(e));
  };

  DNETOR_MAP_BOX.MAP.prototype.maybeAddMarkers = function () {
    var markers = this.$element.data("markers"),
      self = this;
    if (markers) {
      $.each(markers, function (index, item) {
        if (item.position) {
          var position = new DNETOR_MAP_BOX.LatLng(
            item.position.lat,
            item.position.lng
          );
          var marker_option = {
            position: position,
            map: self,
            marker_image: item.marker,
          };

          if (item.popup !== "") {
            marker_option.popup = item.popup;
          }

          var marker = new DNETOR_MAP_BOX.Marker(marker_option);
          self.markers.push(marker);
          self.bounds.extend(marker.getPosition());
        }
      });

      if (self.markers.length < 1) {
        self.setZoom(2);
        self.setCenter(new DNETOR_MAP_BOX.LatLng(33.9, 27.8));
      }

      if (self.markers.length === 1) {
        self.setCenter(self.markers[0].getPosition());
      }

      if (self.markers.length > 1) {
        self.fitBounds(self.bounds);
      }
    }
  };

  var UbeMapboxHandler = function ($scope, $) {
    var $map_box = $scope.find(".dnetor-map-box");
    let element = $map_box[0];

      function updateMapHeight() {
          let height = $(element).data("options")?.map_height ?? 350;
          let height_tablet = $(element).data("options")?.map_height_tablet ?? height;
          let height_mobile = $(element).data("options")?.map_height_mobile ?? height;

          if ($(window).width() <= 1024 && height_tablet !== '') {
              height = height_tablet;
          }

          if ($(window).width() < 768) {
              if( height_mobile !== ''){
                  height = height_mobile;
              } else {
                  if(height_tablet !== ''){
                      height = height_tablet;
                  }
              }
          }

          $(element).css("height", height + "px");
      }

      updateMapHeight();

      $(window).resize(function() {
          updateMapHeight();
      });

    new DNETOR_MAP_BOX.MAP($map_box[0]);
  };
  window.addEventListener("elementor/frontend/init", () => {
    if (
      typeof map_box_config !== "undefined" &&
      map_box_config.accessToken !== ""
    ) {
      mapboxgl.accessToken = map_box_config.accessToken;
      elementorFrontend.hooks.addAction(
        "frontend/element_ready/dnetor-mapbox.default",
        UbeMapboxHandler
      );
    }
  });
})(jQuery);
