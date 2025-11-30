import axios from "axios";
import { useAuthStore } from "../stores/auth";

const API_URL = "http://localhost/backend/api";

export function api() {
  const auth = useAuthStore();

  return axios.create({
    baseURL: API_URL,
    headers: {
      Authorization: auth.token ? `Bearer ${auth.token}` : ""
    }
  });
}
