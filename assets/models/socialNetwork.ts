import utils from "../services/utils"
import Link from "./Link"

class SocialNetwork {
  constructor () {
    this.links = [] as Link[]
  }

  id: string
  label: string
  links: Link[]
}

export default SocialNetwork