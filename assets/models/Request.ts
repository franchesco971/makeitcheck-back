import Benefit from "./Benefit"
import Contract from "./Contract."
import User from "./user"

export default class Request {
    id: string
    requestStatus: number
    requestDate?: string
    contract?: Contract
    provider?: User
}