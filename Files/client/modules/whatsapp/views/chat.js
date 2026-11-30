define("modules/whatsapp/views/chat", ["exports", "view"], function (_exports, _view) {
  "use strict";

  Object.defineProperty(_exports, "__esModule", {
    value: true
  });
  _exports.default = void 0;
  _view = _interopRequireDefault(_view);
  function _interopRequireDefault(e) { return e && e.__esModule ? e : { default: e }; }
  /************************************************************************
   * EspoCRM WhatsApp Plugin - Chat View
   * Renders the PlugaWAPI panel embedded in an iframe.
   ************************************************************************/

  class _default extends _view.default {
    template = 'whatsapp:chat';
    setup() {
      super.setup();
    }
    afterRender() {
      super.afterRender();
    }
  }
  _exports.default = _default;
});
//# sourceMappingURL=chat.js.map ;