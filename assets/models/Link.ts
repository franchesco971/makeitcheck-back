import utils from "../services/utils"
import socialNetwork from "./socialNetwork"
import User from "./user"

export default class Link {
    id: string
    url: string
    socialNetwork: socialNetwork
    user?: User
}