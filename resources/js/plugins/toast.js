import { toast } from "vue3-toastify";

export default {
  install(app) {
    app.config.globalProperties.$toast = {
      success: (msg, options = {}) => toast.success(msg, options),
      error: (msg, options = {}) => toast.error(msg, options),
      info: (msg, options = {}) => toast.info(msg, options),
      warning: (msg, options = {}) => toast.warn(msg, options),
    };
  },
};
