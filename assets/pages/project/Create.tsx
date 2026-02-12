import moment from 'moment';
import * as React from 'react';
import { Schema } from 'rsuite';
import { ItemDataType } from 'rsuite/lib/@types/common';
import { ValueType } from 'rsuite/lib/RangeSlider';
import Benefit from '../../models/Benefit';
import MEvent from '../../models/Event';
import FrenchDepartment from '../../models/FrenchDepartment';
import FrenchRegion from '../../models/FrenchRegion';
import Project from '../../models/Project';
import benefitService from '../../services/benefit.service';
import eventService from '../../services/event.service';
import LocationService from '../../services/Location.service';
import ProjectService from '../../services/Project.service';
import { toast } from 'react-toastify';
import { RouteComponentProps, useHistory, useParams } from 'react-router-dom'
import StepOne from './form/StepOne';
import StepTwo from './form/StepTwo';
import StepThree from './form/StepThree';

interface InputPickerData {
    label: string;
    value: string;
}

type FormSteps = {
    step1: boolean,
    step2: boolean,
    step3: boolean,
}

interface CreateProps{
    id?: string
}

const Create: React.FunctionComponent<RouteComponentProps> = () => {
    const params = useParams<CreateProps>();
    // console.log(params)
    const projectId = params.id ?? null
    // const [projectId, setProjectId] = React.useState(params.id ?? null)
    // const data = [{label:'test', value:1},{label:'test2', value:2}]
    const [project, setProject] = React.useState(new Project)
    // const [selectedEvent, setSelectedEvent] = React.useState(new MEvent)
    // const [selectedRegion, setSelectedRegion] = React.useState(new FrenchRegion)

    // const [events, setEvents] = React.useState([] as InputPickerData[])
    // const [benefits, setBenefits] = React.useState([] as InputPickerData[])
    // const [departments, setDepartments] = React.useState([] as InputPickerData[])
    // const [regions, setRegions] = React.useState([] as InputPickerData[])

    const [steps, setSteps] = React.useState({ step1: false, step2: false, step3: false } as FormSteps)

    // const [benefitFields, setbenefitFields] = React.useState<Benefit[]>([])
    const history = useHistory();

    

    const handleSubmitEvent = (checkStatus: boolean, event: React.FormEvent<HTMLFormElement>) => {
        // event.preventDefault();
        console.log(event)
    }

    // const handleInputChange = (value: string, { target }: React.SyntheticEvent<HTMLElement>) => {
    //     let { name } = target as HTMLInputElement
    //     setProject({ ...project, [name]: value })
    //     // console.log(project)
    // }

    // const handleLocationChange = (value: string, { target }: React.SyntheticEvent<HTMLElement>) => {
    //     let { name } = target as HTMLInputElement
    //     let location = project.location
    //     location = { ...location, [name]: value }
    //     setProject({ ...project, ["location"]: location })

    //     // console.log(project)
    // }

    // const handleSelectEvent = (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => {
    //     console.log(value)
    //     let Mevent = new MEvent()
    //     Mevent.id = item.value
    //     Mevent.label = item.label
    //     // setSelectedEvent({...project, [name]: value})
    //     // let {name} = target
    //     let name = item.groupBy ?? ''
    //     // console.log(name)
    //     setProject({ ...project, [name]: Mevent })
    //     console.log(project)
    // }

    // const handleSelectDate = (date?: Date, event?: React.SyntheticEvent<HTMLElement>, property: string = 'startDate') => {
    //     // console.log(date)
    //     let newDate = moment(date).format('yy-MM-DD h:mm:ss')
    //     // console.log(property, newDate)
    //     // console.log(moment(newDate).toDate())
    //     setProject({ ...project, [property]: newDate })
    //     console.log(project)
    // }

    // const handleCheck = (value: any, checked: boolean, event: React.SyntheticEvent<HTMLElement>) => {
    //     // console.log(checked)
    //     setProject({ ...project, transportFree: checked })
    //     console.log(project)
    // }

    const validateStep = (event: React.SyntheticEvent<Element, Event>, step: number, ref: React.MutableRefObject<any>, value: boolean = true) => {
        // event.preventDefault();
        // if (!ref?.current?.check()) {
        //     console.log("error")
        // }
        // steps.step1 = true;
        if (ref?.current?.check()) {
            let stepLabel = 'step' + step
            setSteps({ ...steps, [stepLabel]: value })
            console.log(steps)
        }
    }

    const createProject = async (event: React.FormEvent<HTMLFormElement>) => {
        event.preventDefault();
        console.log(project)
        try {
            let projectResponse;
            if (projectId) {
                projectResponse = await ProjectService.putProject(project)
            } else {
                projectResponse = await ProjectService.postProject(project)
            }
            
            console.log(projectResponse)
            toast.success("Le project est crée")
            history.replace('/')
        } catch (error) {
            toast.error("Erreur dans la création du project")
        }

    }

    // const handleSelectRegion = async (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => {
    //     let region = new FrenchRegion()
    //     region.id = item.value
    //     region.label = item.label

    //     setSelectedRegion(region)
    //     const departments = await LocationService.getDepartments(region.id)
    //     const tabDepartments = departments.map((department) => {
    //         return { label: department.label, value: department.id }
    //     })
    //     setDepartments(tabDepartments)
    // }

    // const cleanRegion = () => {
    //     setSelectedRegion(new FrenchRegion)
    // }

    // const cleanDepartment = () => {
    //     setProject({ ...project, ['location']: undefined })
    // }

    // const handleSelectDepartment = (value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => {
    //     let department = new FrenchDepartment()
    //     department.id = item.value
    //     department.label = item.label
    //     department.region = selectedRegion
    //     if (project.location) {
    //         let location = project.location
    //         location.frenchDepartment = department
    //         // console.log(location)
    //         setProject({ ...project, ['location']: location })
    //     }

    //     // console.log(project)
    // }

    

    // const changeBenefitFields = (index: number = 0, type: string = 'add') => {
    //     let benefitsTab = [...benefitFields];
    //     // console.log(index, type, benefitsTab)
    //     if (type == 'add') {
    //         benefitsTab.push(new Benefit)

    //     } else {
    //         benefitsTab.splice(index, 1)
    //     }
    //     // console.log(benefitsTab)
    //     setbenefitFields(benefitsTab)
    // }

    // const handleSelectBenefit = (index: number, benefit: Benefit, item: ItemDataType) => {
    //     let benefitsTab = [...benefitFields];
    //     let benefitTab = benefitsTab[index];
    //     // let event = project.event ?? null
    //     benefitTab.id = item.value
    //     benefitTab.label = item.label
    //     benefitsTab[index] = benefitTab
    //     setbenefitFields(benefitsTab)

    //     setProject({ ...project, ['benefits']: benefitsTab })
    //     // }        
    // }

    React.useEffect(() => {
        console.log('useeffect create')
        async function init() {
            // setProjectId(params.id ?? null)
            // const events = await eventService.getEvents()
            // const tabEvents = events.map((event) => {
            //     return { label: event.label, value: event.id, groupBy: "event" }
            // })
            // setEvents(tabEvents)

            

            setProject(new Project)

            // const regions = await LocationService.getRegions()
            // const tabRegions = regions.map((region) => {
            //     return { label: region.label, value: region.id }
            // })
            // setRegions(tabRegions)

            // const departments = await LocationService.getDepartments()
            // const tabDepartments = departments.map((department) => {
            //     return {label: department.label, value: department.id}
            // })
            // setDepartments(tabDepartments)
            console.log(projectId)
            if (projectId) {
                const getProject = await ProjectService.getProject(projectId)
                // getProject.deadlineDate = undefined
                // delete getProject.deadlineDate
                // getProject.startDate = undefined
                // delete getProject.startDate
                // getProject.endDate = undefined
                // delete getProject.endDate
                // getProject.event = undefined
                // delete getProject.event
                // getProject.transportFree = undefined
                // delete getProject.transportFree
                console.log(getProject)
                // project.title = getProject.title
                // project.description = getProject.description
                // project.event = getProject.event?.id
                // newProject = new Project
                console.log(project)
                // console.log(JSON.stringify(project, ['title']))
                // setProject(JSON.parse(JSON.stringify(project)))
                setProject(getProject)
            }
        }
        init()
    }, [projectId])

    return (
        <div>
            <h1>Création de projet</h1>

            <h3>Evenement</h3>
            { !steps.step1 && 
                <StepOne 
                    validateStep={validateStep}
                    // handleInputChange={handleInputChange} 
                    // events={events} 
                    // handleSelectEvent={handleSelectEvent} 
                    // handleSelectDate={handleSelectDate} 
                    // handleCheck={handleCheck}
                    project={project}
                    setProject={setProject}
                    // projectId={projectId}
                /> 
            }
            { steps.step1 && !steps.step2 &&
                <StepTwo 
                    // handleLocationChange={handleLocationChange} 
                    // regions={regions} 
                    // handleSelectRegion={handleSelectRegion} 
                    // cleanRegion={cleanRegion} 
                    // selectedRegion={selectedRegion}
                    // departments={departments}
                    // handleSelectDepartment={handleSelectDepartment}
                    // cleanDepartment={cleanDepartment}
                    validateStep={validateStep}
                    project={project}
                    setProject={setProject}
                    // projectId={projectId}
                />
            }
            { steps.step1 && steps.step2 && !steps.step3 &&
                <StepThree 
                    createProject={createProject}
                    // changeBenefitFields={changeBenefitFields}
                    // benefitFields={benefitFields}
                    // benefits={benefits}
                    // handleSelectBenefit={handleSelectBenefit}
                    validateStep={validateStep}
                    // formValue={project}
                    // projectId={projectId}
                    project={project}
                    setProject={setProject}
                />
            }
        </div>
    )
}

export default Create;