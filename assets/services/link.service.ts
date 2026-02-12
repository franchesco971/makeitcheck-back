import axios from "axios";
import { API_URL } from "../config";
import Link from "../models/Link";

class LinkService {
    public static readonly RESOURCE = "links";

    async post(toPost: any): Promise<Link> {
        let response = await axios.post<Link>(API_URL + LinkService.RESOURCE, toPost)
        return response.data
    }

    async put(toPut: any) {
        let response = await axios.put<Link>(API_URL + LinkService.RESOURCE + "/" + toPut["id"], toPut)
        return response.data
    }
}
 
export default new LinkService;