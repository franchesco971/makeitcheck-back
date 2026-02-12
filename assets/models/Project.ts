import Benefit from "./Benefit"
import Contract from "./Contract."
import Event from "./Event"
import Location from "./Location"
import User from "./user"

export default class Project {

    id: string
    startDate?: string
    status: number
    event: Event
    description: string
    title: string
    deadlineDate?: string
    endDate?: string
    transportFree?: boolean
    location?: Location = new Location
    applicant: User
    contracts: Contract[] = []

    benefits?: Benefit[]
}